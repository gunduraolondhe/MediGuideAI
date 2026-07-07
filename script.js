function sendMessage(){

let input=document.getElementById("userInput");

let question=input.value.toLowerCase().trim();

let answer="Sorry, I don't understand your question. Please consult a doctor for medical advice.";

if(question.includes("hello") || question.includes("hi")){

answer="Hello! How can I help you today?";

}

else if(question.includes("fever")){

answer="Drink plenty of water, take adequate rest, and consult a doctor if your fever continues.";

}

else if(question.includes("headache")){

answer="Take sufficient rest, stay hydrated, and seek medical advice if the pain is severe.";

}

else if(question.includes("cough")){

answer="Drink warm fluids, avoid cold drinks, and consult a doctor if the cough persists.";

}

else if(question.includes("cold")){

answer="Keep yourself warm, drink warm water, and get enough sleep.";

}

else if(question.includes("medicine")){

answer="Always take medicines exactly as prescribed by your doctor.";

}

else if(question.includes("water")){

answer="Adults should generally drink around 2–3 litres of water each day.";

}

else if(question.includes("exercise")){

answer="Aim for at least 30 minutes of moderate exercise most days of the week.";

}

let chat=document.getElementById("chatArea");

chat.innerHTML += "<div class='user'><b>You:</b> "+input.value+"</div>";

chat.innerHTML += "<div class='bot'><b>AI:</b> "+answer+"</div>";

chat.scrollTop=chat.scrollHeight;

input.value="";

}
function showTip(){

let tips=[

"Drink at least 2 litres of water every day.",

"Eat fresh fruits and vegetables.",

"Walk for 30 minutes daily.",

"Sleep for 7 to 8 hours every night.",

"Avoid excessive sugar and junk food.",

"Wash your hands regularly.",

"Exercise at least five days a week.",

"Reduce stress through meditation.",

"Take medicines on time as prescribed.",

"Avoid smoking and excessive alcohol."

];

let random=Math.floor(Math.random()*tips.length);

document.getElementById("tipText").innerHTML=tips[random];

}