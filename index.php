<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Welcome - TodoList Pink</title>
  <link rel="stylesheet" href="">
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Sego UI', sans-serif;
      background: linear-gradient(135deg, #ffd6ec, #ffe3f1);
      height: 100vh:
      display: flex:
      align-items: center:
      justify-content: center:
    }

    .container {
        text-align: center;
        background: white;
        padding: 40px;
        border-radius: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0,1);
        width: 90%px;
        max-width: 500px;
    }
    
    h1 {
      font-size: 2.5rem;
      color: #d63384;
      margin-bottom: 10px;
    }

    p {
      color:#666;
      font-size: 1rem;
      margin-bottom: 20px;
    }

    .btn {
        padding: 12px 30px;
        border: none;
        border-radius: 25px;
        background-color: #ff66b2;
        color: white;
        font-size: 1rem;
        cursor: pointer;
        transition: background-color 0.3s;
        text-decoration: none;
    }

    .btn:hover {
        background-color: #ff3385;
    }
  </style>
</head>
<body>
  <div class="container">
  <h1>Welcome to Your ToDo List</h1>
  <p>Atur semua aktivitas dengan tampilan yang menarik</p>
  <a href="todo.php" class="btn">Mulai Sekarng</a>
</div>

</body>
</html>