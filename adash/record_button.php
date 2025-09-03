<?php
session_start();
include('../config/config.php');
include('../login/encryptor.php');

if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
  header("Location: ../login/login.php");
  exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard - PETPAL</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
  }

  .container {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    padding: 20px;
    max-width: 1100px;
    width: 100%;
  }

  h2 {
    color: #194e86;
    text-align: center;
    margin-bottom: 20px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  th,
  td {
    border: 1px solid #ddd;
    padding: 8px;
    text-align: left;
  }

  th {
    background-color: #0085dd;
    color: #ffffff;
  }

  tr:nth-child(even) {
    background-color: #f2f2f2;
  }

  .close-btn {
    background-color: #0085dd;
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    display: block;
    margin: 20px auto 0;
  }

  .close-btn:hover {
    background-color: #165da3;
  }

  .filter-btns {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-bottom: 20px;
  }

  .filter-btn {
    background-color: #0085dd;
    color: #ffffff;
    border: none;
    padding: 10px 20px;
    border-radius: 4px;
    cursor: pointer;
    text-decoration: none;
  }

  .filter-btn:hover {
    background-color: #007bda;
    color: white;
  }

  .record-container {
    display: none;
  }
</style>

<body>
  <div class="container-fluid">
    <div class="row">
    <?php include ('admin_sidebar.php'); ?>


      <div class="col-10 content">
        <div class="row mt-3 mb-3 align-items-center">
          <div class="col">
            <div class="search-container">
              <i class="fas fa-search search-icon"></i>
              <input type="text" placeholder="Search..." class="search-bar">
            </div>
          </div>
          <div class="col-auto d-flex align-items-center">
            <img src="img/logoo.png" alt="Girl Image" class="round-image">
            <button class="btn btn-link ms-3">
              <i class="fas fa-sign-out-alt"></i>
            </button>
          </div>
        </div>

        <div class="container">
          <div class="filter-btns">
            <a href="petadopt.php" class="filter-btn">Adoption Record</a>
            <a href="petboarding.php" class="filter-btn">Boarding Record</a>
            <a href="petfoster.php" class="filter-btn">Foster Record</a>
          </div>
          <button id="cancel-btn" class="close-btn" style="display: none;">Cancel</button>
        </div>
      </div>

    </div>
  </div>
</body>