<!DOCTYPE html>
<html>
<head>
  <title>Hello World</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/blueimp-md5/2.19.0/js/md5.min.js"></script>
</head>
<body>

  <?php if (isset($_GET["api"])) {
    echo '{
        "author": "icaro"
      }';
  } else {
     ?>

  <?php
  $loginInfo = [
    "username" => "admin",
    "password" => "e10adc3949ba59abbe56e057f20f883e",
  ];

  $loginStatus = false;

  if (isset($_POST["name"]) && isset($_POST["password"])) {
    // acesso ao banco de dados procurando registro onde o nome e senha sejam iguais aos fornecidos # METODO PDO
    if (
      $_POST["name"] == $loginInfo["username"] &&
      $_POST["password"] == $loginInfo["password"]
    ) {
      $loginStatus = true;
      //echo "Hello " . $_POST["name"];
      // echo ""
    } else {
      echo "<h3 class='error'>Invalid username or password</h3><hr>";
    }
  }

  if (!$loginStatus) { ?>
    <form action="./" method="post">
      <label for="name">Name:</label>
      <input type="text" id="name" name="name"/>
      <br/>
      <br/>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password"/>
      <input type="submit" value="Submit">
    </form>
  <?php }
  if (!$loginStatus) { ?>
      <script>
        document.querySelector('form').addEventListener('submit', function(e){
          const passwordInput = document.getElementById('password');
          passwordInput.value = md5(passwordInput.value);
        })
      </script>
  <?php }

  } ?>
</body>
</html>
