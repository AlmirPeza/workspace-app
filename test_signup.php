<?php
   ini_set('display_errors', 1);
   ini_set('display_startup_errors', 1);
   error_reporting(E_ALL);

   session_start();
   require_once 'php/db.php';

   echo "<h2>Test Signup</h2>";
   echo "<pre>Session: " . print_r($_SESSION, true) . "</pre>";

   try {
       $email = 'test_' . time() . '@example.com';
       $password = 'secure123';
       $hashed_password = password_hash($password, PASSWORD_DEFAULT);

       echo "Attempting to insert user: $email<br>";

       $stmt = $conn->prepare('INSERT INTO users (email, password) VALUES (?, ?)');
       if (!$stmt) {
           throw new Exception('Prepare statement failed: ' . $conn->error);
       }
       $stmt->bind_param('ss', $email, $hashed_password);
       if ($stmt->execute()) {
           echo "User inserted successfully: $email<br>";
           $_SESSION['success'] = 'Test signup successful.';
       } else {
           throw new Exception('Insert failed: ' . $conn->error);
       }
       $stmt->close();

       // Verify insertion
       $stmt = $conn->prepare('SELECT * FROM users WHERE email = ?');
       $stmt->bind_param('s', $email);
       $stmt->execute();
       $result = $stmt->get_result();
       if ($result->num_rows > 0) {
           echo "User found in database:<br>";
           while ($row = $result->fetch_assoc()) {
               echo "ID: {$row['id']}, Email: {$row['email']}, Created: {$row['created_at']}<br>";
           }
       } else {
           echo "User not found in database!<br>";
       }
       $stmt->close();
       $conn->close();
   } catch (Exception $e) {
       echo "Error: " . $e->getMessage() . "<br>";
       error_log("Test signup failed: " . $e->getMessage());
   }
   ?>