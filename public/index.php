 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Page - E-commerce</title>
    <link rel="stylesheet" href="style.css">
     <!-- Latest compiled and minified CSS -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

<!-- jQuery library -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<!-- Latest compiled JavaScript -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script> 
    
    
    <style>
    
    * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    color: #333;
    background-color: #f4f4f4;
}

/* Header */
header {
    display: flex;
    align-items: center;
	height:50px;
    justify-content: space-between;
    padding: 10px 20px;
    background-color: #333;
    color: #fff;
}

.logo {
    font-size: 24px;
}

.search-bar {
    padding: 8px;
    width: 50%;
    border-radius: 5px;
    border: none;
}

.header-icons a {
    margin-left: 20px;
    color: #fff;
    text-decoration: none;
}

/* Product Grid */
.product-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    padding: 20px;
    justify-content: center;
}

.product {
    background-color: #fff;
    border-radius: 5px;
    padding: 15px;
    width: calc(25% - 20px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.product img {
    max-width: 100%;
    border-radius: 5px;
}

.product h4 {
    margin: 10px 0;
}

.product p {
    color: #888;
}

.product a {
     padding: 10px;
    color: #fff;
    background-color: #25d366;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.add-to-cart {
    padding: 10px;
    color: #fff;
    background-color: #00B2FF;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}

.add-to-cart:hover {
    background-color: #555;
}

/* Footer */
footer {
    text-align: center;
    padding: 10px;
    background-color: #333;
    color: #fff;
    position: relative;
    bottom: 0;
    width: 100%;
}

/* Responsive */
@media (max-width: 768px) {
    .product {
        width: calc(50% - 20px);
    }
}

@media (max-width: 480px) {
    .product {
        width: 100%;
    }

    .search-bar {
        width: 80%;
    }
}

</style>
</head>
<body>

    <!-- Header -->
    <header>
        <div class="logo">OnlinePrise</div>
        <input type="text" placeholder="Search for products..." class="search-bar">
        <div class="header-icons">
            <a href="#" class="account">Account</a>
            <a href="#" class="cart">Cart</a>
        </div>
    </header>

    <!-- Main Content - Product Grid -->
    <main class="product-grid">
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239428.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694240042.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239902.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239951.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239611.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239936.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239531.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239450.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239354.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1644912938.jpg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1644912879.jpg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239248.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239406.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239492.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239569.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239655.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239675.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239593.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239514.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239428.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239336.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1644912907.jpg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239633.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1694239468.jpeg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
        <div class="product">
            <img src="https://hairwigbd.com/uploads/product/product-image-1644912988.jpg" alt="Product Image">
            <h4>Human Hair Cap</h4>
            <p>$19.99</p>
             <button class="add-to-cart" onclick="openMessenger()">Messenger</button>
             <a href="https://wa.me/4915147356274"> WhatsApp</a>
        </div>
        
       
        
      
    </main>
    
     <div id="fb-customer-chat" class="fb-customerchat"></div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2023 OnlinePrise. All rights reserved.</p>
    </footer>

</body>
</html>


 <script>
      var chatbox = document.getElementById('fb-customer-chat');
      chatbox.setAttribute("page_id", "107253735554699");
      chatbox.setAttribute("attribution", "biz_inbox");
    </script>

    <!-- Your SDK code -->
   <script>
      window.fbAsyncInit = function() {
        FB.init({
          xfbml            : true,
          version          : 'v20.0'
        });
      };

      (function(d, s, id) {
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) return;
        js = d.createElement(s); js.id = id;
        js.src = 'https://connect.facebook.net/en_US/sdk/xfbml.customerchat.js';
        fjs.parentNode.insertBefore(js, fjs);
      }(document, 'script', 'facebook-jssdk'));
  
  
  
  
    function openMessenger(){
         
              
              window.open("https://www.messenger.com/t/100080326003770/", '_blank');
  }
  
      function openWhatsApp(){
         
              
              window.open("https://wa.me/4915147356274");
  }
  
  
  
  https://wa.link/o37exr
</script>
