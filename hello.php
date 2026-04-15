<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MAN88</title>
</head>
<style>
     body {
        background-image: url("fileanh/anhdep.png");
        background-size: cover;      
        background-position: center;   
        background-repeat: no-repeat;  
        height: 100vh;
        margin: 0;
    }
    body {
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center; 
            align-items: center;     
            background-color: #f0f0f0;
        }
        .box {
            width: 300px;
            margin: 100px auto;
            padding: 20px;
            background: #c6ff54;
            border-radius: 10px;
            text-align: center;        
        }
        button{
            padding: 10px 20px;
            background: blue;
            color: #f0f0f0;
            border: none;
            border-radius: 5px;
            text-shadow: black 1px 2px 3px;
            box-shadow: black 5px 6px 7px;
        }
        .chodao {
    width: 350px;    
    border-radius: 20px;
    box-shadow: 0 10px 20px rgba(0,0,0,0.4);
    display: block;
    margin: 20px auto;
}

    
</style>
<body>
    <div class="box">
    <button onclick="randomSo(this)">Random số</button>
    <p id="ketqua"></p>
    <p id="tong"></p>
    </div>
    <img src="fileanh/hihi.png" class="chodao">
    <script>
        function randomSo() {
            let a = Math.floor(Math.random() *10) + 1;
            let b = Math.floor(Math.random() *10) + 1;
            let c = Math.floor(Math.random() *10) + 1;

            let tong = a + b + c;

            
            document.getElementById("ketqua").innerText ="Số: " +  a  + " - " + b + " - " + c;
            document.getElementById("tong").innerText ="Tổng: " + tong;
   
           
        }
    </script>
</body>
</html>
