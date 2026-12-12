<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  	<script src="<?= BASEURLKU; ?>writable/assets/js/core/jquery.3.2.1.min.js"></script>
    <title>Hello World</title>
</head>
<body style="font-family:sans-serif; text-align:center; padding-top:80px;">
    <h1 id="blokhasil">??</h1>
  	<script>
      	cek();
      
      	setInterval(() => {
        	cek();  	
        }, 10000);
      
      	function cek(){
            $.ajax({
                url: "<?= BASEURLKU; ?>cek_polling",
                method: "GET",
                cache: "false",
                timeout: 20000,
                success: function(respon){
                    let data = JSON.parse(atob(respon));
                    if(data.kode == "01"){
                        $("#blokhasil").html("Update Terakhir: " + data.tgljam);
                    }else{
                        $("#blokhasil").html("Update Terakhir: ???");
                    }
                },
                error: function(){
                    $("#blokhasil").html("Update Terakhir: ??");
                }
            });
        }
  	</script>
</body>
</html>