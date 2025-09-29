<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>arrow</title>
    <style>
        /* square at the top*/
    .square {
        height: 60px;
        width: 15000px;
        margin: 0px;
        padding: 0px;
        border: 0px;
        background-color: #0805A4;
        display: inline-block; 
        color: white;
        font-size: 40px;
    }

        /* arrow at the top*/
    .arrow {
	    width: 0;
	    height: 0;
        margin: 0px;
        padding: 0px;
        border: 0px;
	    border-top: 30px solid transparent;
	    border-left: 60px solid #0805A4;
	    border-bottom: 30px solid transparent;
        display: inline-block; 
    }

    .container2 {
        padding: 0px;
        margin: 0px;
        display: flex;
        flex-direction: row;
    }

    body {
        padding: 0px;
        margin: 0px;
    }

    .bottom-footer {
        position: fixed;
        bottom: 0;
    }

    </style>


</head>
<body>
    <header>
        <div class="container2">
        <div class="square">
             <p1> Hospital company name </p1> 
             <button type="button" onclick="window.location.href='logout.php'" class="cancelbtn">Log out</button>
             
        </div> 
        
        <div class="arrow"></div>
        </div>
    </header>
</body>
</html>