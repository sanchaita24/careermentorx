// form validation
let submitBtn = document.getElementById("sbt_btn");


function valid_name() {
    var name = document.getElementById("name").value;
    
    if (name == "" || name == null) {


        document.getElementById("error_name").innerText = "please fill empty field"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("name").classList.add('is-invalid')

    }
   
    else {
        document.getElementById("error_name").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        document.getElementById("name").classList.remove('is-invalid')
    }
}



function valid_email() {
    var email = document.getElementById("email").value;
    let emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

    if (email == "" || email == null) {


        document.getElementById("error_email").innerText = "please fill empty field"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("email").classList.add('is-invalid')

    }
    else if (!emailRegex.test(email)) {

        document.getElementById("error_email").innerText = "enter valid name "
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("email").classList.add('is-invalid')


    }
    else {
        document.getElementById("error_email").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        document.getElementById("email").classList.remove('is-invalid')
    }
}



function passwordValid() {
    var password = document.getElementById("password").value;
    let pwsRegex = /^(?=.*[0-9])(?=.*[!@#$%^&*])(?=.*[a-z])(?=.*[A-Z])[a-zA-Z0-9!@#$%^&*]{8,16}$/;

    if (password == "" || password == null) {

        document.getElementById("error_password").innerText = "please fill the password"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("password").classList.add('is-invalid')

    }
    else if (!pwsRegex.test(password)) {

        document.getElementById("error_password").innerText = "enter valid password"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("password").classList.add('is-invalid')


    }
    else {
        document.getElementById("error_password").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        document.getElementById("password").classList.remove('is-invalid')
    }
}


function showpassword(){
    let checked=document.getElementById("password_check").checked
    let showHide=document.getElementById("span")

    if(checked)
    {
        showHide.innerHTML="Hide password"
       document.getElementById("password").type="text"
    }
    else{
        showHide.innerHTML="show password"
       document.getElementById("password").type="password"
    }


}

function confirmpassword() {
    var password = document.getElementById("password").value;
    var cpassword = document.getElementById("cpassword").value;
    console.log("cpass:", cpassword);

    if (cpassword == "" || cpassword == null) {
        document.getElementById("error_cpassword").innerText = "please enter confirm password"
        document.getElementById("sbt_btn").disabled = true
        cpassword.classList.add('is-invalid')
    }
    else if (password === cpassword) {
        document.getElementById("error_cpassword").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        cpassword.classList.remove('is-invalid')
    }
    else {
        document.getElementById("error_cpassword").innerText = "confirm password not match"
        document.getElementById("sbt_btn").disabled = true
        cpassword.classList.add('is-invalid')
    }
}



function address() {
    
    var address = document.getElementById("address").value;
    var addressRegex = /^[a-zA-Z0-9,/-/\s]+$/;
    console.log("address:", address);

    if (address=="" || address==null) {
        document.getElementById("error_address").innerText = "Please enter the address"
        document.getElementById("sbt_btn").disabled = true
        address.classList.add('is-invalid')
    }
    else if (!addressRegex.test(address)) {
        document.getElementById("error_address").innerText = "Please enter valid address"
        document.getElementById("sbt_btn").disabled = true
        address.classList.add('is-invalid')
    }
    else {
        document.getElementById("error_address").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        address.classList.remove('is-invalid')
    }
}



function mobile_check() {
    var mobile = document.getElementById("mobile").value;
    let mobileRegex = /^[0-9]{5,10}$/;

    if (mobile == "" || mobile == null) {


        document.getElementById("error_mobile").innerText = "please fill mobile number"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("mobile").classList.add('is-invalid')

    }
    else if (!mobileRegex.test(mobile)) {

        document.getElementById("error_mobile").innerText = "enter valid number "
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("mobile").classList.add('is-invalid')


    }
    else {
        document.getElementById("error_mobile").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        document.getElementById("mobile").classList.remove('is-invalid')
    }
}


function pincode_valid() {
    var pin = document.getElementById("pin").value;
    let pinRegex = /^[0-9]{6}$/;

    if (pin == "" || pin == null) {


        document.getElementById("error_pin").innerText = "please fill mobile number"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("pin").classList.add('is-invalid')

    }
    else if (!pinRegex.test(pin)) {

        document.getElementById("error_pin").innerText = "enter valid pincode"
        document.getElementById("sbt_btn").disabled = true
        document.getElementById("pin").classList.add('is-invalid')


    }
    else {
        document.getElementById("error_pin").innerText = ""
        document.getElementById("sbt_btn").disabled = false
        document.getElementById("pin").classList.remove('is-invalid')
    }
}

// stop default submit 
//comment it out when we declared the form ation because it also stop the form submittion
// document.getElementById("enroll-form").addEventListener("submit", function (e) {
//     e.preventDefault();
//     valid_email(); 

//     if (!submitBtn.disabled) {
//         alert("Form submitted successfully!");
//         this.submit(); 
//     }
// });

 $(document).ready(function () {

//     window.addEventListener("scroll", function () {
//         if (window.pageYOffset > 33) {
//             $(".form").removeClass("d-none");

//             $("#enroll-form").css({
//                 'display': 'block',
//                 'position': 'absolute',
//                 'top': '-166rem',
//                 'left': '66%',
//                 'background': 'aliceblue'

//             });
//             console.log("scroll work");
//         }
//         else {
//             $(".form").css({
//                 'background-color': 'blue'
//             });
//         }

//     });

 

 });
