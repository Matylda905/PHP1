<html>
    <head>
    </head>
    <body>

<form action="welcome.php" method="post">
        radky: <input type="number" name="row"><br>
        sloupce: <input type="number" name="col"><br>
        <input type="submit">
    </form>

    <form action="seznam.php" method="get">
        Slovo: <input type="text" name="word"><br>
        Pocet: <input type="number" name="count"><br>
        <input type="submit">
    </form>

    <form action="inputs.php" method="post">
    1.    Text: <input type="text" name="text"><br><br>
    2.    Password: <input type="password" name="password"><br><br>
    3.    Email: <input type="email" name="email"><br><br>
    4.    Search: <input type="search" name="search"><br><br>
    5.    Tel: <input type="tel" name="tel"><br><br>
    6.    URL: <input type="url" name="url"><br><br>
    7.    Number: <input type="number" name="number"><br><br>
    8.    Range: <input type="range" name="range" min="0" max="100"><br><br>
    9.    Date: <input type="date" name="date"><br><br>
    10.    Datetime-local: <input type="datetime-local" name="datetime_local"><br><br>
    11.    Month: <input type="month" name="month"><br><br>
    12.    Time: <input type="time" name="time"><br><br>
    13.    Week: <input type="week" name="week"><br><br>
    14.    Checkbox: <input type="checkbox" name="checkbox" value="checked"><br><br>
    15.    Radio: 
           <input type="radio" name="radio" value="option1"> Option 1
           <input type="radio" name="radio" value="option2"> Option 2<br><br>
    16.    Color: <input type="color" name="color"><br><br>
    17.    File: <input type="file" name="file"><br><br>
           <input type="hidden" name="hidden" value="hiddenValue">
    18.    Button: <input type="button" value="Click Me" onclick="alert('Button clicked!')"><br><br>
    19.    Reset: <input type="reset" value="Reset Form"><br><br>
    20.    Submit: <input type="submit" value="Submit Form">
    </form>



    </body>
</html>