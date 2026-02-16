<!DOCTYPE html>
<html>
<head>
    <title>Student Support Login</title>
    <script src="https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js"></script>
</head>
<body style="text-align:center; margin-top:100px; font-family:Arial;">

    <h1>Student Support Portal</h1>
    <button onclick="googleLogin()">Login with Google</button>

    <script type="module">
        // 🔹 Import Firebase modules
        import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
        import { getAuth, signInWithPopup, GoogleAuthProvider } 
        from "https://www.gstatic.com/firebasejs/10.12.0/firebase-auth.js";

        // 🔹 Your Firebase config (paste yours here)
        const firebaseConfig = {
            apiKey: "YOUR_API_KEY",
            authDomain: "YOUR_AUTH_DOMAIN",
            projectId: "YOUR_PROJECT_ID",
            appId: "YOUR_APP_ID"
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const provider = new GoogleAuthProvider();

        window.googleLogin = function () {
            signInWithPopup(auth, provider)
            .then((result) => {
                const user = result.user;

                // Save user info in sessionStorage
                sessionStorage.setItem("userName", user.displayName);
                sessionStorage.setItem("userEmail", user.email);

                window.location.href = "dashboard.php";
            })
            .catch((error) => {
                alert("Login Failed: " + error.message);
            });
        }
    </script>

</body>
</html>
