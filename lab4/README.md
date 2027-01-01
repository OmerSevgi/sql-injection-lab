# Lab 4 — Blind SQL Injection in an Unexpected Place (HTTP User-Agent Header)

## Vulnerable code (`lab4.php`)

The page itself shows no input fields — it looks like a blank site. But every request's `User-Agent` header is written straight into an `UPDATE` statement with no sanitization, and the result is never shown to the visitor (fully blind):

```php
$query = "UPDATE employee SET user_agent ='" . $_SERVER["HTTP_USER_AGENT"] . "' WHERE id = " . $_SESSION["userid"] .";";
```

![Vulnerable query: UPDATE employee SET user_agent from the User-Agent header](image1.png)

Since there's no visible output to confirm the injection, this has to be exploited **blind**, using response time as the signal (a classic time-based blind SQLi).

## Step 1 — Intercept the request in Burp Suite

Opening the request in Burp Suite shows the normal `User-Agent` header being sent on every page load, along with the session cookie that ties the request to `userid`:

![Normal request/response pair in Burp Suite, with the User-Agent header highlighted](image2.png)

## Step 2 — Confirm the injection with SLEEP()

Replacing the `User-Agent` value with a payload that breaks out of the string and calls `SLEEP(5)` causes the server to delay its response by 5 seconds if the injection works:

```
1' * sleep(5) * '1
```

![User-Agent header replaced with the sleep(5) payload](image3.png)

The response came back ~5 seconds later, confirming the injection point:

![Confirmed 5-second delay after sending the sleep(5) payload](image4.png)

## Step 3 — Extract data with a conditional SLEEP

With a working time-based blind injection, each character of the database name can be recovered one position and one candidate letter at a time, using `IF()` to make the delay conditional on a guess being correct:

```
1' * (select if(substr(database(),1,1) = 'a', sleep(5), '1')) * '1
```

If the request is slow, position 1 of `database()` is `'a'`; if it returns immediately, try the next letter, and so on for each position. Repeating this across all positions and candidate characters (scripted in a real engagement rather than done by hand) recovers the database name letter by letter.

## Result

**Database name: `ddii`**

## Takeaway

Blind injection points aren't limited to form fields — any attacker-controlled request data that reaches a query unsanitized is exploitable, including HTTP headers like `User-Agent`, `Referer`, or cookies. When a query's result isn't reflected anywhere in the response, timing (`SLEEP()`) becomes the oracle: a true/false condition is encoded as "slow response" vs. "fast response," which is enough to extract arbitrary data one bit or one character at a time.
