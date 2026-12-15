<html>
    <head>

        <style>

            h1{
                color: #3e205c;
            }

            body{
                color: #b09ec3;
            }



        </style>

        <title>Workshop#HTML-FORM</title>
    </head>
   
    <body>
        <form action = "#" method = "get">
            <table>
                <thead>
                    <tr>
                        <th colspan = "2"><h1>Workshop#HTML-FORM</h1></th>
                    </tr>


                    <tr>
                        <td>First Name</td>
                        <td><input type = "text" name = "first_name" /></td>
                    </tr>

                    <tr>
                        <td>Last Name</td>
                        <td><input type = "text" name = "last_name" /></td>
                    </tr>

                    <tr>
                        <td>Birthday</td>
                        <td><input type = "date" name = "birthday" /></td>
                    </tr>

                    <tr>
                        <td>Gender</td>
                        <td><input type = "radio" name = "gender" value = "male" /> Male
                            <input type = "radio" name = "gender" value = "female" /> Female
                        </td>
                    </tr>

                    
                    <tr>
                        <td>Picture</td>
                        <td><input type = "file" name = "picture" /></td>
                    </tr>

                    <tr>
                        <td>Adress</td>
                        <td><textarea name = "adress" rows = "5" cols = "30"></textarea></td>
                    </tr>

                    <tr>
                        <td>Favorite Color</td>
                        <td><select name = "favorite_color">
                            <option value = "red">Red</option>
                            <option value = "green">Green</option>
                            <option value = "blue">Blue</option>
                        </select></td>
                    </tr>

                    <tr>
                        <td><br>
                        <input type = "checkbox" name = "subscribe" /> Subscribe to newsletter
                        </td>
                    </tr>

                    <tr>
                       <td><br><input type = "reset" value = "Reset" /></td>
                       <td><br><input type = "submit" value = "Submit" /></td>
                    </tr>

        </form>
    </body>
</html>