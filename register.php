<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bootstrap page</title>
    
    <link href="css/bootstrap.min.css" rel="stylesheet">
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Logo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="rgester.php">Ragester</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="login.php">login</a>
        </li>    
      </ul>
    </div>
  </div>
</nav>
       <div class="container"> 
        <h2 class="text-center mt-5">Registration From</h2>
        <div class="border border-danger border-2 mb-5 mt-5 p-4">
            <form action="send.php" method="post">
                <table class="table">
                    <tr>
                        <td>Name</td>
                        <td><input type="text" class="form control" name="n1"></td>
                    </tr>
                    <tr>
                        <td>Password</td>
                        <td><input type="password" class="form-control" name="pwd"></td>
                    </tr>
                    <tr>
                      <td>email</td>
                      <td><input type="email" class="form-control" name="email"></td>
                    </tr>
                    <tr>
                        <td>City</td>
                        <td><select name="city" class="form-control" name="city">
                           <option>prayagraj</option>
                            <option>Hariyana</option>
                            <option>uttar pradesh</option>
                            <option>jaunpur</option>
                            <option>varanshi</option>
                        </select></td>
                    </tr>
                </table>
                <button type="submit">submit</button>
            </form>
        </div>
       </div>
</body>
</html>