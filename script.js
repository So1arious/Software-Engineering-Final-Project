/* function sendMail(){
  let parms= {
    name : document.getElementById("name").value,
    email : document.getElementById("email").value,
    subject : document.getElementById("subject").value,
    message : document.getElementById("message").value,
  }
  emailjs.send("service_ixn3scv","template_s6hejnv",parms).then(alert("Email Sent!!"))
}  
*/

function sendMail() {
  const form = document.getElementById("checkout-form");

  // Make sure required fields are filled out
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  let parms = {
    name: document.getElementById("name").value,
    email: document.getElementById("email").value,
    subject: "Solfege Music Shop - Order Confirmation",
    message: "Order Items: " + document.getElementById("order_details").value +
             "\nTotal Paid: $" + document.getElementById("total").value +
             "\nShipping Address: " + document.getElementById("shipping_address").value
  };

  emailjs.send("service_ixn3scv", "template_s6hejnv", parms)
    .then(function () {
      alert("Email Sent!!");

      // Add hidden checkout input so PHP saves the order & clears the cart
      const checkoutInput = document.createElement("input");
      checkoutInput.type = "hidden";
      checkoutInput.name = "checkout";
      checkoutInput.value = "Place Order";
      form.appendChild(checkoutInput);

      form.submit();
    }, function (error) {
      alert("Failed to send email: " + JSON.stringify(error));
    });
}
