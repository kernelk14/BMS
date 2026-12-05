<?php
class ResidentModel extends Core_Model
{
    var $table = 'family_members';
    var $primaryKey = 'member_id';

    function _filters($filters)
    {
        $where = array();
        $params = array();
        if (!is_array($filters)) { $filters = array(); }

        $q = isset($filters['q']) ? trim((string)$filters['q']) : '';
        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = "(m.full_name LIKE ? OR h.household_no LIKE ? OR m.occupation LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }

        $relationship = isset($filters['relationship']) ? trim((string)$filters['relationship']) : '';
        if ($relationship !== '') {
            $where[] = 'm.relationship = ?';
            $params[] = $relationship;
        }

        $sql = '';
        if (count($where) > 0) { $sql = ' WHERE ' . implode(' AND ', $where); }
        return array('sql' => $sql, 'params' => $params);
    }

    function paginateResidents($perPage = 20, $page = null, $pageParam = 'page', $filters = array())
    {
        $perPage = (int)$perPage;
        if ($perPage < 1) { $perPage = 20; }
        $pageParam = $pageParam ? (string)$pageParam : 'page';
        if ($page === null) {
            $page = function_exists('input') ? input($pageParam, 1) : (isset($_GET[$pageParam]) ? $_GET[$pageParam] : 1);
        }
        $page = (int)$page;
        if ($page < 1) { $page = 1; }

        if (!$this->ready()) { return new Core_Paginator(array(), 0, $perPage, $page, $pageParam); }
        $db = $this->db;
        $f = $this->_filters($filters);
        $whereSql = $f['sql'];
        $params = $f['params'];

        $countSql = "SELECT COUNT(*) AS aggregate
                     FROM family_members m
                     JOIN families fa ON m.family_id = fa.family_id
                     JOIN households h ON fa.household_id = h.household_id" . $whereSql;
        $res = $db->query($countSql, $params);
        $row = $db->fetch($res);
        $total = ($row && isset($row['aggregate'])) ? (int)$row['aggregate'] : 0;

        $lastPage = $perPage > 0 ? (int)ceil($total / $perPage) : 1;
        if ($lastPage < 1) { $lastPage = 1; }
        if ($page > $lastPage) { $page = $lastPage; }
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT m.member_id, m.full_name, m.relationship, m.date_of_birth, m.occupation, m.income, m.immunization,
                       h.household_id, h.household_no,
                       CASE WHEN mh.is_pregnant = 1 THEN 1 ELSE 0 END AS is_pregnant
                FROM family_members m
                JOIN families fa ON m.family_id = fa.family_id
                JOIN households h ON fa.household_id = h.household_id
                LEFT JOIN maternal_health mh ON mh.member_id = m.member_id" . $whereSql . "
                ORDER BY m.full_name ASC, m.member_id ASC
                LIMIT " . (int)$perPage . " OFFSET " . (int)$offset;
        $res = $db->query($sql, $params);
        $rows = $db->fetchAll($res);
        if (!is_array($rows)) { $rows = array(); }
        return new Core_Paginator($rows, $total, $perPage, $page, $pageParam);
    }
}
