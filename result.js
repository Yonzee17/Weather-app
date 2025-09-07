
async function weather(){
    try{
        const response1 = await fetch(`http://localhost/WEATHERAPP/weather.php`);
        let data1= await response1.json();
        console.log(data1);
    
    document.querySelector("#description1").innerHTML=data1[0].Description;
    document.querySelector("#humidity1").innerHTML="Humidity: "+data1[0].Humidity;
    document.querySelector("#day1").innerHTML=data1[0].Day_Date;
    document.querySelector("#pressure1").innerHTML="Pressure: "+data1[0].Pressure+"hpa";
    document.querySelector("#temp1").innerHTML="Temperature: "+data1[0].Temperature+"°C";
    document.querySelector("#wind1").innerHTML="Wind Speed: "+data1[0].Wind_Speed+"m/s";
    document.querySelector("#icon1").src="https://openweathermap.org/img/wn/"+data1[0].Icon+".png";
    
    
    document.querySelector("#description2").innerHTML=data1[1].Description;
    document.querySelector("#humidity2").innerHTML="Humidity: "+data1[1].Humidity+"%";
    document.querySelector("#day2").innerHTML=data1[1].Day_Date;
    document.querySelector("#pressure2").innerHTML="Pressure: "+data1[1].Pressure+"hpa";
    document.querySelector("#temp2").innerHTML="Temperature: "+data1[1].Temperature+"°C";
    document.querySelector("#wind2").innerHTML="Wind Speed: "+data1[1].Wind_Speed+"m/s";
    document.querySelector("#icon2").src="https://openweathermap.org/img/wn/"+data1[1].Icon+".png"
    
    document.querySelector("#description3").innerHTML=data1[2].Description;
    document.querySelector("#humidity3").innerHTML="Humidity: "+data1[2].Humidity+"%";
    document.querySelector("#day3").innerHTML=data1[2].Day_Date;
    document.querySelector("#pressure3").innerHTML="Pressure: "+data1[2].Pressure+"hpa";
    document.querySelector("#temp3").innerHTML="Temperature: "+data1[2].Temperature+"°C";
    document.querySelector("#wind3").innerHTML="Wind Speed: "+data1[2].Wind_Speed+"m/s";
    document.querySelector("#icon3").src="https://openweathermap.org/img/wn/"+data1[2].Icon+".png"
    
    document.querySelector("#description4").innerHTML=data1[3].Description;
    document.querySelector("#humidity4").innerHTML="Humidity: "+data1[3].Humidity+"%";
    document.querySelector("#day4").innerHTML=data1[3].Day_Date;
    document.querySelector("#pressure4").innerHTML="Pressure: "+data1[3].Pressure+"hpa";
    document.querySelector("#temp4").innerHTML="Temperature: "+data1[3].Temperature+"°C";
    document.querySelector("#wind4").innerHTML="Wind Speed: "+data1[3].Wind_Speed+"m/s";
    document.querySelector("#icon4").src="https://openweathermap.org/img/wn/"+data1[3].Icon+".png"
    
    document.querySelector("#description5").innerHTML=data1[4].Description;
    document.querySelector("#humidity5").innerHTML="Humidity: "+data1[4].Humidity+"%";
    document.querySelector("#day5").innerHTML=data1[4].Day_Date;
    document.querySelector("#pressure5").innerHTML="Pressure: "+data1[4].Pressure+"hpa";
    document.querySelector("#temp5").innerHTML="Temperature: "+data1[4].Temperature+"°C";
    document.querySelector("#wind5").innerHTML="Wind Speed: "+data1[4].Wind_Speed+"m/s";
    document.querySelector("#icon5").src="https://openweathermap.org/img/wn/"+data1[4].Icon+".png";
    
    document.querySelector("#description6").innerHTML=data1[5].Description;
    document.querySelector("#humidity6").innerHTML="Humidity: "+data1[5].Humidity+"%";
    document.querySelector("#day6").innerHTML=data1[5].Day_Date;
    document.querySelector("#pressure6").innerHTML="Pressure :"+data1[5].Pressure+"hpa";
    document.querySelector("#temp6").innerHTML="Temperature: "+data1[5].Temperature+"°C";
    document.querySelector("#wind6").innerHTML="Wind Speed: "+data1[5].Wind_Speed+"m/s";
    document.querySelector("#icon6").src="https://openweathermap.org/img/wn/"+data1[5].Icon+".png"
    
    document.querySelector("#description7").innerHTML=data1[6].Description;
    document.querySelector("#humidity7").innerHTML="Humidity: "+data1[6].Humidity+"%";
    document.querySelector("#day7").innerHTML=data1[6].Day_Date;
    document.querySelector("#pressure7").innerHTML="Pressure: "+data1[6].Pressure+"hpa";
    document.querySelector("#temp7").innerHTML="Temperature: "+data1[6].Temperature+"°C";
    document.querySelector("#wind7").innerHTML="Wind Speed: "+data1[6].Wind_Speed+"m/s";
    document.querySelector("#icon7").src="https://openweathermap.org/img/wn/"+data1[6].Icon+".png"
        }catch (error){
            console.log("Error fetching weather data",error);    }
    }
    weather()