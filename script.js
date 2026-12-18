var service = document.getElementById("service");
var servicePrice = document.getElementById("servicePrice");
var bookingForm = document.getElementById("bookingForm");
var message = document.getElementById("message"); 

service.addEventListener("change", function() { 

    if (service.value == "Waxing") {
        servicePrice.innerHTML = "Service Price: KSh 5,000";
    }
    else if (service.value == "Dreadlocks") {
        servicePrice.innerHTML = "Service Price: KSh 8,000";
    }
    else if (service.value == "Braiding") {
        servicePrice.innerHTML = "Service Price: KSh 5,000";
    }
    else if (service.value == "Nails") {
        servicePrice.innerHTML = "Service Price: KSh 1,000";
    }
    else if (service.value == "Haircut") {
        servicePrice.innerHTML = "Service Price: KSh 750";
    }
    else {
        servicePrice.innerHTML = "Service Price: KSh 0";
    } 

}); 

bookingForm.addEventListener("submit", function(event) { 

    if (service.value == "") {
        event.preventDefault();
        message.innerHTML = "Please select a service.";
        message.style.color = "red";
    } 

});
