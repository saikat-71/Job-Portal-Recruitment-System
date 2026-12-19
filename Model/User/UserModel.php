<?php
require_once __DIR__ . '/../../db/DBConn.php';

class UserModel
{
    private function connection() { $db = new DBConn(); return $db->connect(); }

    public function getUserByEmail($email)
    {
        $conn = $this->connection();
        $stmt = $conn->prepare('SELECT * FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1');
        $stmt->bind_param('s', $email); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $conn->close();
        return $user ?: null;
    }

    public function getUserById($id)
    {
        $conn = $this->connection();
        $stmt = $conn->prepare('SELECT id,name,email,role,gender,dob,contact,address,profile_picture,status,created_at FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $id); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close(); $conn->close();
        return $user ?: null;
    }

    public function registerUser($name, $email, $role, $password, $gender = null, $dob = null, $contact = null, $address = null)
    {
        $conn = $this->connection();
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO users (name,email,role,password,gender,dob,contact,address,status) VALUES (?,?,?,?,?,?,?,?,\'Active\')');
        $stmt->bind_param('ssssssss', $name, $email, $role, $hash, $gender, $dob, $contact, $address);
        $success = $stmt->execute();
        $id = $success ? $conn->insert_id : 0;
        $stmt->close(); $conn->close();
        return $id;
    }

    public function loginCheck($email, $password, $selectedRole = '')
    {
        $user = $this->getUserByEmail($email);
        if (!$user || $user['status'] !== 'Active') return null;
        $valid = password_verify($password, $user['password']);
        // If an older local database stored a plain password, convert it to a secure hash after login.
        if (!$valid && hash_equals((string)$user['password'], (string)$password)) {
            $this->setPassword((int)$user['id'], $password);
            $valid = true;
        }
        if (!$valid) return null;
        if ($selectedRole !== '' && $user['role'] !== $selectedRole) return null;
        return $user;
    }


public function updateProfile($id, $name, $email, $gender, $dob, $contact, $address, $picture = null)
{
    $conn = $this->connection();

    if ($picture !== null) {
        $stmt = $conn->prepare(
            'UPDATE users SET name=?, email=?, gender=?, dob=?, contact=?, address=?, profile_picture=? WHERE id=?'
        );

        $stmt->bind_param(
            'sssssssi',
            $name, $email, $gender, $dob, $contact, $address, $picture, $id
        );
    } else {
        $stmt = $conn->prepare(
            'UPDATE users SET name=?, email=?, gender=?, dob=?, contact=?, address=? WHERE id=?'
        );

        $stmt->bind_param(
            'ssssssi',
            $name, $email, $gender, $dob, $contact, $address, $id
        );
    }

    $ok = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $ok;
}


    public function changePassword($id, $currentPassword, $newPassword)
    {
        $user = $this->getUserByIdWithPassword($id);
        if (!$user || !password_verify($currentPassword, $user['password'])) return false;
        return $this->setPassword($id, $newPassword);
    }

    private function getUserByIdWithPassword($id)
    {
        $conn=$this->connection(); $stmt=$conn->prepare('SELECT id,password FROM users WHERE id=?');
        $stmt->bind_param('i',$id); $stmt->execute(); $row=$stmt->get_result()->fetch_assoc();
        $stmt->close(); $conn->close(); return $row ?: null;
    }

    public function setPassword($id, $password)
    {
        $hash=password_hash($password,PASSWORD_DEFAULT); $conn=$this->connection();
        $stmt=$conn->prepare('UPDATE users SET password=? WHERE id=?'); $stmt->bind_param('si',$hash,$id);
        $ok=$stmt->execute(); $stmt->close(); $conn->close(); if($ok)$this->deleteRememberTokensForUser($id); return $ok;
    }

    public function getUserList()
    {
        $conn=$this->connection(); $result=$conn->query('SELECT id,name,email,role,status,gender, dob, contact, address, created_at FROM users ORDER BY id DESC');
        $rows=$result ? $result->fetch_all(MYSQLI_ASSOC) : []; 
        $conn->close(); 
        return $rows;
    }

   
public function createByAdmin($name, $email, $role, $password, $status, $gender = null, $dob = null, $contact = null, $address = null)
{
    $conn = $this->connection();
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        'INSERT INTO users (name, email, role, password, status, gender, dob, contact, address)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
    );

    $stmt->bind_param(
        'sssssssss',
        $name,
        $email,
        $role,
        $hash,
        $status,
        $gender,
        $dob,
        $contact,
        $address
    );

    $ok = $stmt->execute();

    $stmt->close();
    $conn->close();

    return $ok;
}

    public function emailExistsForOtherUser($email,$id)
    {
        $conn=$this->connection();$stmt=$conn->prepare('SELECT id FROM users WHERE LOWER(email)=LOWER(?) AND id<>? LIMIT 1');$stmt->bind_param('si',$email,$id);$stmt->execute();$found=$stmt->get_result()->fetch_assoc();$stmt->close();$conn->close();return (bool)$found;
    }


public function updateByAdmin(
    $id, $name, $email, $role, $status,
    $password = '', $gender = null, $dob = null,
    $contact = null, $address = null
) {
    if (!$this->getUserById($id) || $this->emailExistsForOtherUser($email, $id)) {
        return false;
    }

    $conn = $this->connection();

    if ($password !== '') {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            'UPDATE users
             SET name=?, email=?, role=?, status=?, password=?,
                 gender=?, dob=?, contact=?, address=?
             WHERE id=?'
        );

        $stmt->bind_param(
            'sssssssssi',
            $name, $email, $role, $status, $hash,
            $gender, $dob, $contact, $address, $id
        );
    } else {
        $stmt = $conn->prepare(
            'UPDATE users
             SET name=?, email=?, role=?, status=?,
                 gender=?, dob=?, contact=?, address=?
             WHERE id=?'
        );

        $stmt->bind_param(
            'ssssssssi',
            $name, $email, $role, $status,
            $gender, $dob, $contact, $address, $id
        );
    }

    $ok = $stmt->execute();

    $stmt->close();
    $conn->close();

    if ($ok && ($password !== '' || $status === 'Inactive')) {
        $this->deleteRememberTokensForUser($id);
    }

    return $ok;
}

    public function activeAdminCount()
    {
        $conn=$this->connection();$result=$conn->query("SELECT COUNT(*) AS total FROM users WHERE role='Admin' AND status='Active'");$count=(int)$result->fetch_assoc()['total'];$conn->close();return $count;
    }

    public function updateUserStatus($id,$status)
    {
        if(!$this->getUserById($id))return false;
        $conn=$this->connection();$stmt=$conn->prepare('UPDATE users SET status=? WHERE id=?');$stmt->bind_param('si',$status,$id);
        $ok=$stmt->execute();$stmt->close();$conn->close();if($ok && $status==='Inactive')$this->deleteRememberTokensForUser($id);return $ok;
    }

    public function deleteUser($id,$currentId)
    {
        if ((int)$id === (int)$currentId) return false;
        if(!$this->getUserById($id))return false;
        $conn=$this->connection();$stmt=$conn->prepare('DELETE FROM users WHERE id=?');$stmt->bind_param('i',$id);
        $ok=$stmt->execute() && $stmt->affected_rows===1;$stmt->close();$conn->close();return $ok;
    }

    public function deleteRememberTokensForUser($userId)
    {
        $conn=$this->connection();$stmt=$conn->prepare('DELETE FROM remember_tokens WHERE user_id=?');$stmt->bind_param('i',$userId);$stmt->execute();$stmt->close();$conn->close();
    }

    public function saveRememberToken($userId,$selector,$tokenHash,$expires)
    {
        $conn=$this->connection();$stmt=$conn->prepare('INSERT INTO remember_tokens (user_id,selector,token_hash,expires_at) VALUES (?,?,?,?)');
        $stmt->bind_param('isss',$userId,$selector,$tokenHash,$expires);$ok=$stmt->execute();$stmt->close();$conn->close();return $ok;
    }

    public function findRememberToken($selector)
    {
        $conn=$this->connection();$stmt=$conn->prepare('SELECT rt.*,u.id,u.name,u.email,u.role,u.status FROM remember_tokens rt JOIN users u ON u.id=rt.user_id WHERE rt.selector=? AND rt.expires_at>NOW() LIMIT 1');
        $stmt->bind_param('s',$selector);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();$stmt->close();$conn->close();return $row ?: null;
    }

    public function deleteRememberToken($selector)
    {
        $conn=$this->connection();$stmt=$conn->prepare('DELETE FROM remember_tokens WHERE selector=?');$stmt->bind_param('s',$selector);$stmt->execute();$stmt->close();$conn->close();
    }
}
