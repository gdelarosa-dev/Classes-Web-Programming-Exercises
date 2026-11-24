<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajax / Jquery</title>

    <style>
        #mensaje {
            color: #F00;
            font-size: 16px;
        }

    </style>

    <script src="js/jquery-4.0.0.min.js"></script>
    <script>
        function enviaAjax() {
            var numero = $('#numero').val();
            if (numero > 0) {
                //$('#mensaje').html('Campo lleno');
                //setTimeout("$('#mensaje').html('');", 5000);
                $.ajax({
                    url         : 'calcula.php',
                    type        : 'post',
                    dataType    : 'text',
                    data        : 'numero=' + numero,
                    success     : function(res) {
                        //$('#mensaje').html(res);
                        if (res == 1) {
                            $('#mensaje').html('APROBADO');
                        } else {
                            $('#mensaje').html('REPROBADO');
                        }
                    }, error: function() {
                            alert('Error archivo no encontrado...');
                        }
                    
                    
                });
            } else {
                $('#mensaje').html('Faltan campos por llenar');
                setTimeout("$('#mensaje').html('');", 5000);
            }
        }
    </script>


</head>
<body>  
    <input type="text" name="numero" id="numero" /><br>
    <a href="javascript:void(0);" onclick="enviaAjax();">
    Enviar con ajax
    </a><br>
    <div id="mensaje"></div>


    
</body>
</html>