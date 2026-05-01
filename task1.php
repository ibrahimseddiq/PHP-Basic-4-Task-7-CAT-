<?php

// User Session Management
/*
    Exercise 1:  User Session Management
- Start a session and store a user's role (e.g., $_SESSION['role'] = 'Admin').
- Implement a check: if the role is 'Admin', print "Access Granted", otherwise print "Access Denied".
- Provide a way to unset the specific 'role' session variable without destroying the entire session.

 */
session_start();

$_SESSION['role'] = 'Admin';

if($_SESSION['role'] == 'Admin') 
    echo  "Access Granted";
else
    echo  "Access Denied";
unset($_SESSION['role']);
