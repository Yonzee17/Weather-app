/*
Student Name: Manish Yonjan
Student ID  : 2417560
*/
const form = document.querySelector("form")
let weather = {
    "apiKey" : "11f8123ef5a106626119a4e961a72431",
    fetchWeather: function(city){
        fetch(
            "https://api.openweathermap.org/data/2.5/weather?q="
            +city+
            "&units=metric&appid=11f8123ef5a106626119a4e961a72431"
            )
            .then((response)=>response.json())
            .then((data)=>this.displayWeather(data));
    },
    displayWeather: function(data){
        const {name} = data;
        const { icon,description } = data.weather[0];
        const { temp,humidity,pressure} = data.main;
        const msecond=data.dt*1000;
        const date = new Date(msecond);
        const finaldate= date.toDateString();
        const { speed } = data.wind;
        document.querySelector(".city").innerText = "Weather in " + name;
        document.querySelector(".icon").src = "https://openweathermap.org/img/wn/"+ icon +".png";
        document.querySelector(".description").innerText = description;
        document.querySelector(".temp").innerText = temp +"°C";
        document.querySelector(".humidity").innerText = "Humidity: "+ humidity +"%";
        document.querySelector(".pressure").innerText = "Pressure: "+ pressure +" milibar";
        document.querySelector(".wind").innerText = "Wind speed: "+ speed +"km/hr";
        document.querySelector(".date").innerHTML = finaldate;
    },
    search: function(){
        this.fetchWeather(document.querySelector(".search-bar").value);
    }
};

document.querySelector(".search button"),addEventListener("click",function(){
    weather.search();

});


form.addEventListener("submit",(event)=>{
    event.preventDefault();
    weather.search();
})

weather.fetchWeather("Omsk");