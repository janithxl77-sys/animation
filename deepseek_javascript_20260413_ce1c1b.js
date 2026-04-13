let currentLocation = "Nagolla";
let temperature = 0;
let weatherCondition = "clear";

function getWeatherAndBackground() {
    // Get location from PHP session
    fetch('get_location.php')
        .then(res => res.json())
        .then(data => {
            currentLocation = data.location;
            let apiKey = "YOUR_API_KEY_HERE";  // same as config.php
            let url = `https://api.openweathermap.org/data/2.5/weather?q=${currentLocation}&appid=${apiKey}&units=metric`;
            
            return fetch(url);
        })
        .then(res => res.json())
        .then(data => {
            if(data.main) {
                temperature = data.main.temp;
                weatherCondition = data.weather[0].main.toLowerCase();
                document.getElementById('weather-info').innerHTML = `
                    🌡️ උෂ්ණත්වය: ${temperature}°C <br>
                    🌥️ තත්වය: ${data.weather[0].description} <br>
                    💧 ආර්ද්‍රතාව: ${data.main.humidity}% <br>
                    🌬️ සුළඟ: ${data.wind.speed} m/s
                `;
                updateBackgroundAnimation();
            } else {
                document.getElementById('weather-info').innerHTML = "කාලගුණ දත්ත ලබා ගැනීමට නොහැකි විය";
                updateBackgroundAnimation();
            }
        })
        .catch(err => {
            console.log(err);
            document.getElementById('weather-info').innerHTML = "API දෝෂයකි";
            updateBackgroundAnimation();
        });
}

// High-quality 8K stainless steel images (replace with your own if needed)
const steelImages8K = [
    "https://images.pexels.com/photos/239309/pexels-photo-239309.jpeg?auto=compress&cs=tinysrgb&w=3840",
    "https://images.pexels.com/photos/210600/pexels-photo-210600.jpeg?auto=compress&cs=tinysrgb&w=3840",
    "https://images.pexels.com/photos/1181415/pexels-photo-1181415.jpeg?auto=compress&cs=tinysrgb&w=3840",
    "https://images.pexels.com/photos/162921/brushed-metal-metal-plates-background-162921.jpeg?auto=compress&cs=tinysrgb&w=3840"
];

function updateBackgroundAnimation() {
    let bgDiv = document.getElementById('bg-animation');
    let randomImage = steelImages8K[Math.floor(Math.random() * steelImages8K.length)];
    
    let overlay = "";
    if(weatherCondition.includes("rain")) {
        overlay = "url('https://cdn.pixabay.com/animation/2022/10/04/00/13/00-13-55-599__480.gif')"; // rain effect
        bgDiv.style.backgroundBlendMode = "overlay";
    } else if(weatherCondition.includes("cloud")) {
        overlay = "linear-gradient(rgba(100,100,100,0.6), rgba(50,50,50,0.6))";
        bgDiv.style.backgroundBlendMode = "darken";
    } else if(weatherCondition.includes("clear")) {
        overlay = "radial-gradient(circle at 30% 40%, rgba(255,215,0,0.2), transparent)";
        bgDiv.style.backgroundBlendMode = "lighten";
    } else {
        overlay = "none";
    }
    
    bgDiv.style.backgroundImage = `url(${randomImage}), ${overlay}`;
    bgDiv.style.backgroundSize = "cover, cover";
    bgDiv.style.backgroundPosition = "center center";
    bgDiv.style.transition = "all 1s ease";
    bgDiv.style.animation = "zoomEffect 20s infinite alternate";
}

// Call every 10 minutes to update weather
getWeatherAndBackground();
setInterval(getWeatherAndBackground, 600000);

// CSS animation for zoom
const style = document.createElement('style');
style.innerHTML = `
@keyframes zoomEffect {
    0% { transform: scale(1); }
    100% { transform: scale(1.05); }
}
`;
document.head.appendChild(style);