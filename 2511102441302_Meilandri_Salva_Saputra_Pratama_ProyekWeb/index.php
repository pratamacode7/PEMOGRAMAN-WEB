<?php

require 'config/koneksi.php';

go(empty($_SESSION['user']) ? 'auth/login.php' : 'pages/dashboard.php');
