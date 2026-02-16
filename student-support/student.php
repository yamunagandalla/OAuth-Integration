<!DOCTYPE html>
<html>
<head>
    <title>Student Support Portal</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <img src="logo.png" class="logo-img">
    <h1>Student Support Portal</h1>
    <p>Login to access student services.</p>

    <button id="loginBtn">Login with Google (Firebase)</button>

    <div id="userInfo" style="margin-top:20px;"></div>
</div>

<!-- Firebase SDK -->
<script type="module">

  import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
  import { getAuth, GoogleAuthProvider, signInWithPopup, signOut } 
    from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

  // 🔥 Paste YOUR Firebase config here
  const firebaseConfig = {
  apiKey: "AIzaSyAq8evAMUyaKkOxvYLNuMXepPRkSzOK9Zo",
  authDomain: "student-support-a994d.firebaseapp.com",
  projectId: "student-support-a994d",
  storageBucket: "student-support-a994d.firebasestorage.app",
  messagingSenderId: "769339549852",
  appId: "1:769339549852:web:623818f63170df0d20a559",
  measurementId: "G-KBHLW6Z55F"
};

  const app = initializeApp(firebaseConfig);
  const auth = getAuth(app);
  const provider = new GoogleAuthProvider();

  const loginBtn = document.getElementById("loginBtn");
  const userInfo = document.getElementById("userInfo");

  loginBtn.addEventListener("click", () => {
    signInWithPopup(auth, provider)
      .then((result) => {
        const user = result.user;

        userInfo.innerHTML = `
          <h3>Welcome ${user.displayName}</h3>
          <p>Email: ${user.email}</p>
          <img src="${user.photoURL}" width="100" style="border-radius:50%;">
          <br><br>
          <button id="logoutBtn">Logout</button>
        `;

        document.getElementById("logoutBtn").addEventListener("click", () => {
          signOut(auth).then(() => {
            userInfo.innerHTML = "";
          });
        });

      })
      .catch((error) => {
        alert(error.message);
      });
  });

</script>

</body>
</html>
