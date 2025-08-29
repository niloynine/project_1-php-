<?php
// Add session_start() at the top of header.php
session_start();
?>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
       <img src="./public/logo.png" alt="Logo" width="100" height="24" class="d-inline-block align-text-top">
    </a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Features</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Category</a>
        </li>
        <?php 
        // Fixed condition: check if user session exists and is not empty
        if(isset($_SESSION["user"]) && !empty($_SESSION["user"])) { ?>
            
            <li class="nav-item">
                <span class="nav-link">Welcome, <?php echo $_SESSION["user"]["username"]; ?>!</span>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="./server/requests.php?logout=true">Logout</a>
            </li>
        <?php } else { ?>
         <li class="nav-item">
          <a class="nav-link" href="?signup=true">Signup</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="?login=true">Login</a>
        </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>