<?php
class UserModel extends Core_Model
{
    var $table = 'users';

    function findByUsername($username)
    {
        if (!$this->ready()) { return null; }
        $res = $this->db->query(
            "SELECT user_id, uname, passwd FROM users WHERE uname = ? LIMIT 1",
            array($username)
        );
        return $res ? $this->db->fetch($res) : null;
    }

    function verifyCredentials($username, $password)
    {
        $user = $this->findByUsername($username);
        if (!$user) { return null; }

        $hash = isset($user['passwd']) ? $user['passwd'] : '';
        $ok = false;

        if ($hash !== '' && function_exists('verify_password')) {
            // Supports hashed passwords; legacy plain-text fallback below
            if (verify_password($password, $hash)) {
                $ok = true;
            }
        }
        if (!$ok && $password === $hash) {
            $ok = true;
        }

        return $ok ? $user : null;
    }
}
