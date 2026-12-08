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

  // Validate required fields (Full Name, Email, Shipping Address)
  if (!form.checkValidity()) {
    form.reportValidity();
    return;
  }

  // Read values using the existing 'name' attributes in cart.php
  let parms = {
    name: form.elements["customer_name"].value,
    email: form.elements["customer_email"].value,
    subject: "Solfege Music Shop - Order Confirmation",
    message:
      "Order Items: " + form.elements["order_details"].value +
      "\nTotal Paid: $" + parseFloat(form.elements["total"].value).toFixed(2) +
      "\nShipping Address: " + form.elements["shipping_address"].value
  };

  function submitOrderToPHP() {
    const checkoutInput = document.createElement("input");
    checkoutInput.type = "hidden";
    checkoutInput.name = "checkout";
    checkoutInput.value = "Place Order";
    form.appendChild(checkoutInput);
    form.submit();
  }

  emailjs.send("service_ixn3scv", "template_s6hejnv", parms)
    .then(function () {
      alert("Email Sent!!");
      submitOrderToPHP();
    })
    .catch(function (error) {
      console.error("EmailJS Error:", error);
      alert("Email failed to send (check console/publicKey), saving order anyway.");
      submitOrderToPHP();
    });
}
