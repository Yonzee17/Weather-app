
    <?php
    header("Content-Type: application/json");
        $city = "Omsk";

    $url =  "https://api.openweathermap.org/data/2.5/weather?q=".$city."&units=metric&appid=11f8123ef5a106626119a4e961a72431";
    $response = file_get_contents($url);
    $data = json_decode($response,true);//converts json into php object
    $timestamp = $data['dt'];
    //convert the timestamp to a day and date
    $date = date("l,y-m-d",$timestamp);
    $Day_Date = $date;
    $temperature = $data['main']['temp'];
    $pressure = $data['main']['pressure'];
    $humidity = $data['main']['humidity'];
    $icon = $data['weather'][0]['icon'];
    $description = $data['weather'][0]['description'];
    $wind_speed = $data['wind']["speed"];


    $servername = "localhost";
    $username = "root";
    $password = "";
    $database = "weather_db";

    $conn = mysqli_connect($servername,$username,$password,$database);
    if($conn){
       //echo "SQL conected <br>";
    }else{
        echo "SQL connection failed<br>".mysqli_connect_error();
    }
    

    /*$createDatabase = "CREATE DATABASE weather_db";
     if(mysqli_query($conn,$createDatabase)){
        echo "Database created";
     }else{
        echo "Failed to create Database!".mysqli_error();
     }*/


    /* $createTable = "CREATE TABLE weather(Id int auto_increment PRIMARY KEY,
     Day_Date varchar(255) not null, Icon varchar(255),Temperature varchar(255) not null,Description
     varchar(255) not null,Wind_speed varchar(255) not null,Pressure varchar(255)not null,Humidity varchar(255) not null)";
     if(mysqli_query($conn,$createTable)){
        echo "Table created sucessfully ";
    }else{
        echo "Failed to create Table ".mysqli_error($conn);
    }*/

    
   $weatherData = "SELECT * FROM weather WHERE Day_Date='$Day_Date'";
   $result = mysqli_query($conn,$weatherData);
    
        $insertData = "INSERT INTO weather(Day_Date,Icon,Temperature,Description,Wind_speed,Pressure,Humidity)
        VALUES('$Day_Date','$icon','$temperature','$description','$wind_speed','$pressure','$humidity')";
        if(mysqli_num_rows($result)>0){
           //echo "Date already exists in database.";
           }else{
             if(mysqli_query($conn,$insertData)){
                //echo "Data inserted sucessfully.";
             }else{
                echo "Failed to insert data.".mysqli_error($conn);
            }
        }
        
        $selectAllData = "SELECT * FROM weather";
        $results = mysqli_query($conn,$selectAllData);
        if(mysqli_num_rows($results)>0){
            while($row = mysqli_fetch_assoc($results)){
                $rows[] = $row; 
            }
           $json_data = json_encode($rows);
            echo $json_data;
        }
        
        /*$createTable1 =  "CREATE TABLE city(Id int auto_increment PRIMARY KEY,
        Day_Date varchar(255) not null, Icon varchar(255),Temperature varchar(255) not null,Description
        varchar(255) not null,Wind_speed varchar(255) not null,Pressure varchar(255)not null,Humidity varchar(255) not null)";
        if(mysqli_query($conn,$createTable1)){
           echo "Table created sucessfully ";
       }else{
           echo "Failed to create Table ".mysqli_error($conn);
       }*/
    ?>
