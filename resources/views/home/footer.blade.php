<!-- resources/views/layouts/footer.blade.php -->
<head>
    <style>
  /* Floating Chatbot Icon */
#chatbot-icon {
    position: fixed;
    bottom: 30px;
    right: 30px;
    width: 70px;
    height: 70px;
    cursor: pointer;
    z-index: 9999;
}

#chatbot-icon img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
}

/* Chatbot Modal */
#chatbot-modal {
    display: none; /* hidden by default */
    position: fixed;
    bottom: 100px;
    right: 30px;
    width: 400px;
    height: 500px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.4);
    z-index: 10000;
    overflow: hidden;
}

#chatbot-modal iframe {
    width: 100%;
    height: 100%;
    border: none;
    border-radius: 15px;
}

/* Close Button */
/* Close Button - Beautiful Glass Red */
#chatbot-close {
    position: absolute;
    top: 8px;
    right: 12px;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    z-index: 10001;
    color: #fff;
    background: rgba(255, 0, 0, 0.85);
    width: 32px;
    height: 32px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 15px rgba(255, 0, 0, 0.5);
    backdrop-filter: blur(3px);
    transition: all 0.25s ease-in-out;
}

/* Hover Effect */
#chatbot-close:hover {
    background: red;
    transform: scale(1.15) rotate(10deg);
    box-shadow: 0 6px 18px rgba(255, 0, 0, 0.6);
}


</style>
</head>
<div class="footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h3>Contact US</h3>
                <ul class="conta">
                    <li><i class="fa fa-map-marker" aria-hidden="true"></i> Address</li>
                    <li><i class="fa fa-mobile" aria-hidden="true"></i> +01 1234569540</li>
                    <li><i class="fa fa-envelope" aria-hidden="true"></i><a href="#"> demo@gmail.com</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h3>Menu Link</h3>
                <ul class="link_menu">
                    <li class="active"><a href="#">Home</a></li>
                    <li><a href="about.html"> about</a></li>
                    <li><a href="room.html">Our Room</a></li>
                    <li><a href="gallery.html">Gallery</a></li>
                    <li><a href="blog.html">Blog</a></li>
                    <li><a href="contact.html">Contact Us</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h3>News letter</h3>
                <form class="bottom_form">
                    <input class="enter" placeholder="Enter your email" type="text" name="Enter your email">
                    <button class="sub_btn">subscribe</button>
                </form>
                <ul class="social_icon">
                    <li><a href="#"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                    <li><a href="#"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                    <li><a href="#"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                    <li><a href="#"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div class="container">
            <div class="row">
                <div class="col-md-10 offset-md-1">
                    <p>
                        © 2019 All Rights Reserved. Design by <a href="https://html.design/"> Free Html Templates</a>
                        <br><br>
                        Distributed by <a href="https://themewagon.com/" target="_blank">ThemeWagon</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!--Start of Tawk.to Script-->
{{-- <script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src='https://embed.tawk.to/692da1e4ef9c8f198281193c/1jbd40q1u';
s1.charset='UTF-8';
s1.setAttribute('crossorigin','*');
s0.parentNode.insertBefore(s1,s0);
})();
</script> --}}
<!--End of Tawk.to Script-->


<!-- Chatbot Floating Icon -->
{{-- <div id="chatbot-icon">
    <img src="icon.webp" alt="Chatbot" />
</div>

<!-- Chatbot iframe modal -->
<div id="chatbot-modal">
    <div id="chatbot-close">&times;</div>
    <iframe src="http://localhost:8501/" frameborder="0"></iframe>
</div> --}}
<!-- Floating chatbot icon -->
<div id="chatbot-icon">
    <img src="icon.webp" alt="Chatbot">
</div>

<!-- Chatbot Modal -->
<div id="chatbot-modal">
    <span id="chatbot-close">&times;</span>
    <iframe src="http://localhost:8501/"></iframe>
</div>

<script>
const icon = document.getElementById("chatbot-icon");
const modal = document.getElementById("chatbot-modal");
const closeBtn = document.getElementById("chatbot-close");

icon.onclick = function() {
    modal.style.display = "block";
}

closeBtn.onclick = function() {
    modal.style.display = "none";
}
</script>

</body>
</html>
