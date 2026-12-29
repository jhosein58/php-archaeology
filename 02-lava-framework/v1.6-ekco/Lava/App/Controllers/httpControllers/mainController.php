<?php

namespace Lava\App\Controllers\httpControllers;
use Lava\Core\DB;
class mainController
{
    public static function setup(): string | int
    {

        // setup database
        DB::connection('users')
            ->table('user', ['user ?', 'pass', 'token', 'firstname', 'lastname']);

        DB::connection('users')
            ->table('admins', ['user ?', 'pass', 'token', 'firstname', 'lastname'])
            ->insert(['master', '123456',
                createToken([
                    'user' => 'master',
                    'pass' => '123456',
                ]),
                'default firstname',
                'default lastname'
            ])
            ->run();

        DB::connection('q_bank')
            ->table('questions', ['name', 'id ?', 'lesson', 'keyword', 'designer',
                'title_text', 'title_img',
                'o1_text', 'o1_img',
                'o2_text', 'o2_img',
                'o3_text', 'o3_img',
                'o4_text', 'o4_img',
            ]);

        return 'database initialized';
    }
    public static function doSignUp(): string | int
    {
        api_textOutput();
        if(!isset($_POST['user'], $_POST['pass'], $_POST['firstname'], $_POST['lastname'])){
            return -1;
        }
        $user = DB::connection('users')->table('user')->select('*')->where("user='" . $_POST['user'] . "'")->run();
        if($user == []){
            $token = createToken(['user' => $_POST['user'], 'pass' => $_POST['pass']]);
            DB::connection('users')->table('user')->insert([$_POST['user'], $_POST['pass'], $token, $_POST['firstname'], $_POST['lastname']])->run();
            return json_encode([
                'token' => $token,
                'userData' => [
                    'username' => $_POST['user'],
                    'firstname' => $_POST['firstname'],
                    'lastname' => $_POST['lastname'],
                    'email' => 'example@exmaple.com',
                    'role' => 'USER'
                ],
            ]);
        }else{
            return 1;
        }
    }
    public static function doLogin(): string | int
    {
        if(!isset($_POST['user'], $_POST['pass'])){
            return -1;
        }
        $user = DB::connection('users')->table('user')->select('*')->where("user='" . $_POST['user'] . "'")->first();
        $admin = DB::connection('users')->table('admins')->select('*')->where("user='" . $_POST['user'] . "'")->first();
        if($user == [] and $admin == []){
            return 1;
        }elseif (isset($admin['pass']) and $_POST['pass'] == $admin['pass']){
            api_jsonOutput();
            return json_encode([
                'token' => $admin['token'],
                'userData' => [
                    'username' => $admin['user'],
                    'firstname' => $admin['firstname'],
                    'lastname' => $admin['lastname'],
                    'email' => 'example@exmaple.com',
                    'role' => 'ADMIN'
                ],
            ]);
        }else{
            if (isset($user['pass']) and $_POST['pass'] == $user['pass']){
                api_jsonOutput();
                return json_encode([
                    'token' => $user['token'],
                    'userData' => [
                        'username' => $user['user'],
                        'firstname' => $user['firstname'],
                        'lastname' => $user['lastname'],
                        'email' => 'example@exmaple.com',
                        'role' => 'USER'
                    ],
                ]);
            }else{
                api_textOutput();
                return 1;
            }
        }
    }
    public static function makeNewQuestion($token): string | int
    {
        api_lock(checkToken($token));
        $admin = DB::connection('users')->table('admins')->select('*')->where("user='" . validateToken($token)->user . "'")->first();
        api_lock($admin != [] and validateToken($token)->pass == $admin['pass']);
        if(!isset($_POST['name'], $_POST['lesson'], $_POST['keyword'], $_POST['designer'])){
            return -1;
        }
        if(!isset($_POST['title_text']) and !isset($_FILES['title_img'])){
            return -1;
        }
        if(!isset($_POST['o1_text']) and !isset($_FILES['o1_img'])){
            return -1;
        }
        if(!isset($_POST['o2_text']) and !isset($_FILES['o2_img'])){
            return -1;
        }
        if(!isset($_POST['o3_text']) and !isset($_FILES['o3_img'])){
            return -1;
        }
        if(!isset($_POST['o4_text']) and !isset($_FILES['o4_img'])){
            return -1;
        }
        $title_text = '';
        $title_img = '';
        $o1_text = '';
        $o2_text = '';
        $o3_text = '';
        $o4_text = '';
        $o1_img = '';
        $o2_img = '';
        $o3_img = '';
        $o4_img = '';

        if(isset($_POST['title_text'])){
            $title_text = $_POST['title_text'];
        }
        if(isset($_FILES['title_img'])){
            $file_name = 'title_' . uniqid() . '.jpg';
            if(storage_uploadImage($file_name,$_FILES['title_img']) == 0){
                $title_img = $file_name;
            }
        }
        if(isset($_POST['o1_text'])){
            $o1_text = $_POST['o1_text'];
        }
        if(isset($_FILES['o1_img'])){
            $file_name = 'o1_' . uniqid() . '.jpg';
            if(storage_uploadImage($file_name,$_FILES['o1_img']) == 0){
                $o1_img = $file_name;
            }
        }
        if(isset($_POST['o2_text'])){
            $o2_text = $_POST['o2_text'];
        }
        if(isset($_FILES['o2_img'])){
            $file_name = 'o2_' . uniqid() . '.jpg';
            if(storage_uploadImage($file_name,$_FILES['o2_img']) == 0){
                $o2_img = $file_name;
            }
        }
        if(isset($_POST['o3_text'])){
            $o3_text = $_POST['o3_text'];
        }
        if(isset($_FILES['o3_img'])){
            $file_name = 'o3_' . uniqid() . '.jpg';
            if(storage_uploadImage($file_name,$_FILES['o3_img']) == 0){
                $o3_img = $file_name;
            }
        }
        if(isset($_POST['o4_text'])){
            $o4_text = $_POST['o4_text'];
        }
        if(isset($_FILES['o4_img'])){
            $file_name = 'o4_' . uniqid() . '.jpg';
            if(storage_uploadImage($file_name,$_FILES['o4_img']) == 0){
                $o4_img = $file_name;
            }
        }
        DB::connection('q_bank')->table('questions')
            ->insert([$_POST['name'], uniqid(),
                $_POST['lesson'], $_POST['keyword'], $_POST['designer'],
                $title_text, $title_img,
                $o1_text, $o1_img,
                $o2_text, $o2_img,
                $o3_text, $o3_img,
                $o4_text, $o4_img,
            ])
            ->run();
        return 0;
    }

    public static function getQuestions($token): string | int
    {
        api_lock(checkToken($token));
        $admin = DB::connection('users')->table('admins')->select('*')->where("user='" . validateToken($token)->user . "'")->first();
        api_lock($admin != [] and validateToken($token)->pass == $admin['pass']);

        $data = DB::connection('q_bank')->table('questions')->select('*')->where("designer='". $admin['user'] ."'")->run();
        $row = [];
        foreach($data as $question){
            $row[] = [
                'id' => $question['id'],
                'name' => $question['name'],
                'lesson' => $question['lesson'],
                'keyword' => $question['keyword'],
                'designer' => $question['designer'],
                'title' => $question['title_text'],
                'o1' => $question['o1_text'],
                'o2' => $question['o2_text'],
                'o3' => $question['o3_text'],
                'o4' => $question['o4_text'],
            ];
        }
        return json_encode($row);

    }

    public static function getLoginInfo($token): string
    {
        $validateToken = validateToken($token);
        api_jsonOutput();
        if(isset($validateToken->user)){
           $user = DB::connection('users')->table('user')->select('*')->where("user='" . $validateToken->user . "'")->first();
            $admin = DB::connection('users')->table('admins')->select('*')->where("user='" . $validateToken->user . "'")->first();

            if(isset($admin['user'])){
                return json_encode([
                    'status' => 0,
                    'userData' => [
                        'username' => $admin['user'],
                        'password' => $admin['pass'],
                        'firstname' => $admin['firstname'],
                        'lastname' => $admin['lastname'],
                        'role' => 'USER',
                    ],
                ]);
            }
            return json_encode([
                'status' => 0,
                'userData' => [
                    'username' => $user['user'],
                    'password' => $user['pass'],
                    'firstname' => $user['firstname'],
                    'lastname' => $user['lastname'],
                    'role' => 'USER',
                ],
            ]);
        }else{
            return json_encode([
                'status' => 1,
            ]);
        }
    }

}