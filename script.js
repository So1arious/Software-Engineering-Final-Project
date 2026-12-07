function sendMail(){
  let parms= {
    name : document.getElementById("name").value,
    email : document.getElementById("email").value,
    subject : document.getElementById("subject").value,
    message : document.getElementById("message").value,
  }
  emailjs.send("service_ixn3scv","template_s6hejnv",parms).then(alert("Email Sent!!"))
}  
