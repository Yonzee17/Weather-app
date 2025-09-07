<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="weather.css">
    
</head>
<body>
    <div class="dai">
    <div class="card">
        <div class="search">
        <form  method="GET" action="<?php echo $_SERVER['PHP_SELF']?>">
            <input type="text" class="search-bar" placeholder="search....." name="t">
            <button><svg stroke="currentColor" fill="currentColor" stroke-width="0" viewBox="0 0 1024 1024" height="1.5em" width="1.5em" xmlns="http://www.w3.org/2000/svg">
                <path
                 d="M909.6 854.5L649.9 594.8C690.2 542.7 712 479 712 412c0-80.2-31.3-155.4-87.9-212.1-56.6-56.7-132-87.9-212.1-87.9s-155.5 31.3-212.1 87.9C143.2 256.5 112 331.8 112 412c0 80.1 31.3 155.5 87.9 212.1C256.5 680.8 331.8 712 412 712c67 0 130.6-21.8 182.7-62l259.7 259.6a8.2 8.2 0 0 0 11.6 0l43.6-43.5a8.2 8.2 0 0 0 0-11.6zM570.4 570.4C528 612.7 471.8 636 412 636s-116-23.3-158.4-65.6C211.3 528 188 471.8 188 412s23.3-116.1 65.6-158.4C296 211.3 352.2 188 412 188s116.1 23.2 158.4 65.6S636 352.2 636 412s-23.3 116.1-65.6 158.4z">
                </path>
            </svg></button>
        </form>
            <form action="results.html">
                <button>view</button>
            </form>
        </div>
        <div class="weather ">
            <h2 class="city">Weather in Omsk</h2>
            <h3 class="date"></h3>
            <h1 class="temp">10°C</h1>
            <div class="flex">
                <img src="https://openweathermap.org/img/wn/13n.png" alt="" class="icon" />
                <div class="description">Rainy</div>
            </div>
            <div class="humidity">Humidity : 60%</div>
            <div class="pressure">Pressure: 45</div>
            <div class="wind">Wind speed : 6.2 km/hr</div>
        </div>
    </div>
</div>
<div>
    <footer> &copy; Manish Yonjan  ID: 2417560</footer>
    <script src="weather.js" defer></script>
</div>
<?php
    $servername="localhost";
    $username="root";
    $password="";
    $database="weather_db";
    
    $conn=mysqli_connect($servername,$username,$password,$database);
    if($conn){
        //echo "SQL connected";
    }else{
        //echo "SQL connection failed".mysqli_connect_error();
    }
    
   /*$createTable="CREATE TABLE Town(id int auto_increment PRIMARY KEY, city varchar(100), Day_date varchar(255) not null, Icon varchar(255) not null, Wind_Speed varchar(255) not null, Pressue varchar(255) not null, Humidity varchar(255) not null, Temperature varchar(255) not null, description varchar(255)not null)";
    if(mysqli_query($conn,$createTable)){
       // echo "Table created succesfully";
    }else{
        echo "failed to create table".mysqli_error($conn);
    }*/ 

   if(isset($_GET['t'])){
     $city = $_GET['t'];
   }else{
     $city = "omsk";
   }
    $url="https://api.openweathermap.org/data/2.5/weather?q=".$city."&units=metric&appid=11f8123ef5a106626119a4e961a72431";

    $response = file_get_contents($url);
    $data = json_decode($response, True);

    $date=$data['dt'];
    $city = $data['name'];
    $humidity = $data['main']['humidity'];
    $temp = $data['main']['temp']; 
    $pressure = $data['main']['pressure'];
    $wind = $data['wind']['speed'];
    $text = $data['weather'][0]['main'];
    $icon = $data['weather'][0]['icon'];
    $existingData = "SELECT * FROM Town WHERE city='$city'";
    $result = mysqli_query($conn, $existingData);

    if(mysqli_num_rows($result)>0){
        $updateData ="UPDATE Town SET Day_Date='$date',Icon='$icon',Temperature='$temp',Wind_Speed='$wind',Pressue='$pressure',Humidity='humidity',description='$text' WHERE city='$city'";
        if(mysqli_query($conn, $updateData)){
          // echo "Data updated successfully";
        }else{
            echo "failed to update data: " . mysqli_error($conn);
        }
    }else{
        $insertData = "INSERT INTO Town(city, Humidity, Temperature, Pressue, Wind_Speed, description, Icon, Day_Date) 
        VALUES ('$city','$humidity', '$temp', '$pressure', $wind, '$text', '$icon', '$date')";
        if (mysqli_query($conn, $insertData)) {
          //echo "Inserted successfully";
        } else {
            echo "Error inserting: " . mysqli_error($conn);
        }
    }
    mysqli_close($conn); 
?>



</body>

</html>