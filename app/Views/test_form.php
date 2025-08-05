<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
</head>
<body>
    <h2>Test Change Password Form</h2>
    <form action="<?= base_url('auth/change-password') ?>" method="post">
        <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
        
        <p>Email: <input type="email" name="email" value="admin@elapor.com" required></p>
        <p>New Password: <input type="password" name="new_password" value="newpass123" required></p>
        <p>Confirm Password: <input type="password" name="confirm_password" value="newpass123" required></p>
        
        <button type="submit">Change Password</button>
    </form>
    
    <p><a href="<?= base_url('debug-db') ?>">Check Database</a></p>
    <p><a href="<?= base_url('auth/login') ?>">Login</a></p>
</body>
</html>
