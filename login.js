function showSignUp() {
    document.getElementById("loginForm").style.display = "none";
    document.getElementById("signUpForm").classList.add("form-card1");
    document.getElementById("signUpForm").style.display = "block";
  
    console.log("lemon tree");
    
  }
  
   
  
  
  function showLogin() {
    document.getElementById("loginForm").style.display = "block";
    document.getElementById("signUpForm").style.display = "none";
  }