<html>
    <head>
        <title>Workshop#HTML-FORM</title>
    </head>

    <body bgcolor="#e8f5e9" text="#ff1493">

        <br><br>

        <table align="center" bgcolor="#ffffff" cellpadding="25" border="1" bordercolor="#f8bbd0">
            <tr>
                <td>
                    <font face="Arial Rounded MT, CordiaUPC" size="6">

                        <h3 align="center"><font color="#d81b60">Workshop#HTML-FORM</font></h3>

                        <form action="#" method="get">
                            <table cellpadding="6" style="color: #ff1493; font-size: 22px;">
                                <tr>
                                    <td>ชื่อ</td>
                                    <td><input type="text" name="first_name" /></td>
                                </tr>

                                <tr>
                                    <td>สกุล</td>
                                    <td><input type="text" name="last_name" /></td>
                                </tr>

                                <tr>
                                    <td><font face="CordiaUPC">วัน/เดือน/ปีเกิด</font></td>
                                    <td><input type="date" name="birthday" /></td>
                                </tr>

                                <tr>
                                    <td>อายุ</td>
                                    <td><input type="text" name="age" /></td>
                                </tr>

                                <tr>
                                    <td>เพศ</td>
                                    <td>
                                        <input type="radio" name="gender" value="male" /> ชาย
                                        <input type="radio" name="gender" value="female" /> หญิง
                                    </td>
                                </tr>

                                <tr>
                                    <td>รูปภาพ</td>
                                    <td><input type="file" name="picture" /></td>
                                </tr>

                                <tr>
                                    <td>ที่อยู่</td>
                                    <td><textarea name="adress" rows="4" cols="28"></textarea></td>
                                </tr>

                                <tr>
                                    <td>สีที่ชอบ</td>
                                    <td>
                                        <select name="favorite_color">
                                            <option value="red">สีแดง</option>
                                            <option value="green">สีเขียว</option>
                                            <option value="blue">สีน้ำเงิน</option>
                                            <option value="yellow">สีเหลือง</option>
                                            <option value="purple">สีม่วง</option>
                                            <option value="pink">สีชมพู</option>
                                            <option value="black">สีดำ</option>
                                            <option value="white">สีขาว</option>
                                        </select>
                                    </td>
                                </tr>

                                <tr>
                                    <td>แนวเพลงที่ชอบ</td>
                                    <td>
                                        <input type="radio" name="music_genre" value="เพื่อชีวิต" /> เพื่อชีวิต
                                        <input type="radio" name="music_genre" value="ลูกทุ่ง" /> ลูกทุ่ง
                                        <input type="radio" name="music_genre" value="อื่นๆ" /> อื่นๆ
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2"><br>
                                        <input type="checkbox" name="subscribe" /> ยินยอมให้เก็บข้อมูล
                                    </td>
                                </tr>

                                <tr>
                                    <td colspan="2" align="center"><br>
                                        <input type="reset" value="Reset" /> &nbsp;&nbsp;
                                        <input type="submit" value="Submit" />
                                    </td>
                                </tr>
                            </table>
                        </form>

                    </font>
                </td>
            </tr>
        </table>

    </body>
</html>