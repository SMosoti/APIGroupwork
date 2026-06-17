
<?php
require_once 'dbconnect.php';s
try{ CREATE TABLE otp_codes (
    id SERIAL PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    code VARCHAR(6) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE
    
);
$conn->exec($sql);
echo "Table users created successfully.";
}catch (Exception $e) {
    echo "Error creating table: " . $e->getMessage();
}
?>
