                                        XSS Demonstration

Overview

This project demonstrates a Cross-Site Scripting (XSS) vulnerability by allowing users to input and render unescaped content in a comment section. The goal is to showcase how improper input handling can lead to security vulnerabilities in web applications.

How It Works

The web page provides a comment input field where users can enter text.

When the "Post Comment" button is clicked, the input is directly inserted into the DOM using innerHTML, making it vulnerable to XSS attacks.

A default XSS payload is injected when the page loads to demonstrate the vulnerability.

XSS Vulnerability

This demonstration includes an example XSS attack where an attacker can inject malicious JavaScript code:

Example Payloads

<img src=x onerror=alert('Hacked!')>

<iframe src="javascript:alert('Assignment')"></iframe>

These payloads execute JavaScript when rendered by the browser, allowing attackers to steal user data, manipulate content, or perform other malicious actions.

                             How to Test
                             
                             Open the index.html file in a browser.
                             
                             Enter a malicious script in the comment box (e.g.,<img src=x onerror=alert('Hacked!')> ).
                             
                             Click the "Post Comment" button.
                             
                             The script will execute, demonstrating the vulnerability.
                             
                             Observe the pre-loaded XSS payload execution when the page loads.


Disclaimer

[*] This project is for educational purposes only. Do not use these techniques on unauthorized systems.

