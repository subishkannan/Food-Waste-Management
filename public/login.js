const registerForm = document.getElementById("registerForm");
const loginForm = document.getElementById("loginForm");

registerForm?.addEventListener("submit", async function (e) {
    e.preventDefault(); // stop page refresh

    const name = document.getElementById("name").value.trim();
    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("password").value.trim();

    try {
        const res = await fetch("/api/register", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ name, email, password })
        });

        const data = await res.json();

        if (res.ok) {
            alert(data.message); // ✅ User registered successfully!
            window.location.href = "signin.html"; // redirect to login page
        } else {
            alert("❌ " + data.error);
        }
    } catch (err) {
        console.error("Error:", err);
        alert("Something went wrong, please try again.");
    }
});

loginForm?.addEventListener("submit", async function (e) {
    e.preventDefault();

    const email = e.target.email.value.trim();
    const password = e.target.password.value;

    try {
        const res = await fetch("/api/signin", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email, password })
        });

        const data = await res.json();

        if (res.ok) {
            alert(data.message);
            window.location.href = "index.html";
        } else {
            alert("❌ " + data.error);
        }
    } catch (err) {
        console.error("Error:", err);
        alert("Something went wrong, please try again.");
    }
});
