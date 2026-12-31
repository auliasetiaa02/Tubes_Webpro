
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f5f5e9;
    color: #333;
}

header {
    background: #245b43;
    color: white;
    text-align: center;
    padding: 35px 15px;
}

nav {
    background: #17432f;
    text-align: center;
    padding: 15px;
    position: sticky;
    top: 0;
}

nav a {
    color: white;
    text-decoration: none;
    margin: 0 15px;
    transition: 0.3s;
}

nav a:hover {
    color: #f5d77a;
}

section {
    padding: 45px 8%;
    text-align: center;
}

section h2 {
    color: #245b43;
    margin-bottom: 20px;
}

.container {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 20px;
}

.card {
    background: white;
    width: 280px;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 3px 10px #0002;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-7px);
}

.card img {
    width: 100%;
    height: 180px;
    object-fit: cover;
}

.card h3 {
    margin: 15px;
    color: #245b43;
}

.card p {
    padding: 0 15px 20px;
}

form {
    max-width: 450px;
    margin: auto;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

input, textarea {
    padding: 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
    font: inherit;
}

textarea {
    height: 120px;
}

button {
    padding: 12px;
    background: #245b43;
    color: white;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}

button:hover {
    background: #17432f;
}

.hasil {
    margin: 15px auto;
    color: #245b43;
    font-weight: bold;
}

footer {
    background: #17432f;
    color: white;
    text-align: center;
    padding: 20px;
}

@media (max-width: 600px) {
    nav a {
        margin: 0 7px;
    }

    section {
        padding: 30px 5%;
    }

    .card {
        width: 100%;
    }
}
