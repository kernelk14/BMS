<?php
class AuthController extends AppController
{
    function login()
    {
        $login_success = session()->getFlash('login_success', null);
        if (auth_check() && empty($login_success)) {
            redirect(route('home'));
            return;
        }

        $errs = errors();
        session()->clearErrors();
        $oldUname = old('uname', '');
        session()->clearOld();

        $data = array(
            'title' => 'Login',
            'login_error' => session()->getFlash('login_error', null),
            'login_success' => $login_success,
            'errors' => $errs,
            'old_uname' => $oldUname,
        );
        view('auth/login', $data);
    }

    function authenticate()
    {
        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
            && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

        $form = $this->request->only(array('uname', 'passwd'));
        $form['uname'] = trim((string)(isset($form['uname']) ? $form['uname'] : ''));

        $errs = validate($form, array(
            'uname' => 'required',
            'passwd' => 'required',
        ));
        if (count($errs) > 0) {
            if ($isAjax) {
                json(array('ok' => false, 'message' => 'Please fill in all fields.', 'errors' => $errs), 422);
                return;
            }
            with_input(array('uname' => $form['uname']));
            with_errors($errs);
            session()->flash('login_error', 'Please fill in all fields.');
            redirect(route('login'));
            return;
        }

        $user = model('User')->verifyCredentials($form['uname'], $form['passwd']);
        if ($user) {
            session_regen(true);
            session_set('user_id', isset($user['user_id']) ? $user['user_id'] : null);
            session_set('uname', isset($user['uname']) ? $user['uname'] : $form['uname']);
            $msg = 'Welcome, ' . (isset($user['uname']) ? $user['uname'] : $form['uname']) . '!';
            if ($isAjax) {
                json(array('ok' => true, 'message' => $msg, 'redirect' => route('home')));
                return;
            }
            session()->flash('login_success', $msg);
            redirect(route('login'));
            return;
        }

        if ($isAjax) {
            json(array('ok' => false, 'message' => 'Invalid username or password.'), 401);
            return;
        }
        with_input(array('uname' => $form['uname']));
        session()->flash('login_error', 'Invalid username or password.');
        redirect(route('login'));
    }

    function logout()
    {
        session_destroy_safe();
        redirect(route('login'));
    }
}
