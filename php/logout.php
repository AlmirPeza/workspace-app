<?php
// This script logs the user out by clearing their session and redirects them to the sign-in page.

// 1. Resume the session to access session data (if any)
session_start(); // Located in /php/logout.php; used when user clicks "Logout" in navbar across all pages

// 2. Remove all session variables for a clean logout
session_unset();   // Clears $_SESSION array
session_destroy(); // Ends the session and removes session file on the server

// 3. Redirect the now-logged-out user back to the sign-in page
header('Location: ../signin.php'); // Sends HTTP Location header to navigate to signin.php
exit(); // Ensures no further code executes after redirect