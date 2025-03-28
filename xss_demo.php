<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XSS Demonstration</title>
    <link rel="icon" type="image/png" href="icon.png">
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #121212;
    color: #ffffff;
    margin: 0;
    padding: 20px;
    text-align: center;
}

.container {
    max-width: 600px;
    background: #1e1e1e;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(255, 255, 255, 0.1);
    margin: auto;
}

h2 {
    color: #ffffff;
}

input[type="text"] {
    width: 80%;
    padding: 10px;
    border: 1px solid #444;
    border-radius: 5px;
    font-size: 16px;
    background: #2a2a2a;
    color: #ffffff;
    outline: none;
}

input[type="text"]::placeholder {
    color: #bbbbbb;
}

button {
    padding: 10px 15px;
    border: none;
    background-color: #007bff;
    color: white;
    font-size: 16px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.3s ease;
}

button:hover {
    background-color: #0056b3;
}

#comment-section {
    margin-top: 20px;
    text-align: left;
}

.comment {
    background: #2a2a2a;
    padding: 10px;
    border-radius: 5px;
    margin-bottom: 10px;
    border-left: 4px solid #007bff;
    color: #ffffff;
}

    </style>

    
</head>
<body>

    <div class="container">
        <h2>Leave a Comment</h2>
        
        <input type="text" id="comment-box" placeholder="comment here">

        <button onclick="display_Comment()">Post Comment</button>

        <div id="comment-section"></div>
    </div>

    <script>
        function display_Comment() {
            let input = document.getElementById("comment-box").value.trim();

            if (input !== "") {
                let commentDiv = document.createElement("div");


                commentDiv.classList.add("comment");

                // xss Vulnerable: directly inserting user input as HTML
                commentDiv.innerHTML = input; 

                document.getElementById("comment-section").appendChild(commentDiv);


                document.getElementById("comment-box").value = "";


            } else {
                alert("Please enter a comment!");
            }            
        }
        window.onload = function () {  //this will work when page is loaded
        let defaultXSS = document.createElement("div");
        
        defaultXSS.classList.add("comment");

        // Inject XSS payload
        defaultXSS.innerHTML = "<img src=x onerror=alert('Hacked!')>";

        document.getElementById("comment-section").appendChild(defaultXSS);

        // example payload for performaing xss is 
        // [*] <img src=x onerror=alert('Assignment')>
        // 
        // [*] <iframe src="javascript:alert('Assignment')"></iframe>
    
    };
    </script>
</body>
</html>