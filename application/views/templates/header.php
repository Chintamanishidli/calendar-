<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Calendar</title>
  <link rel="stylesheet" href="<?php echo base_url('pubblic/css/style.css'); ?>">
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f3f3f3;
      margin: 0;
      padding: 0;
    }

    header {
      background: #0078d7;
      color: white;
      padding: 15px;
      text-align: center;
    }

    .container {
      width: 90%;
      margin: 20px auto;
      background: white;
      border-radius: 10px;
      padding: 20px;
    }

    table.calendar {
      width: 100%;
      border-collapse: collapse;
    }

    table.calendar th,
    table.calendar td {
      border: 1px solid #ccc;
      text-align: center;
      height: 80px;
    }

    table.calendar th {
      background-color: #0078d7;
      color: white;
    }

    .event {
      background-color: #ffefc6;
      padding: 4px;
      border-radius: 4px;
    }
  </style>
</head>

<body>
  <header>
    <h1>📅 My Calendar</h1>
  </header>
  <div class="container">