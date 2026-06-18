<?php
session_start();
session_destroy();
header("Location: ../index.php?sucess=Logged out successfully");
exit();
