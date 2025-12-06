
<div align="center">
	<div align="center" style="display:inline-block; background-color:#d48331;">
        <div style="background-color:rgba(198, 52, 52, 0.95); display:inline-block; width:100%; height:100px; text-align:center;color:#fff;align-content:center;">
            <h2 style="margin-top:40px;">LEAVE APPLICATION</h2>
        </div>

                <table class="table" style="background-color:rgb(255,249,249); color: #4a4646; padding:40px;">
                    <tr><td>NAME :</td><td style="position:relative;top:10px;"><h3>{{$body1}}</h3></td></tr>
                    <tr><td>E-MAIL :</td><td style="position:relative;top:10px;"><h3>{{$body2}}</h3></td></tr>
                    <tr><td>DEPARTMENT :</td><td style="position:relative;top:10px;"><h3>{{$body3}}</h3></td></tr>
                    <tr><td>DESIGNATION :</td><td style="position:relative;top:10px;"><h3>{{$body4}}</h3></td></tr>
                    <tr><td>LEAVE TYPE :</td><td style="position:relative;top:10px;"><h3>{{$body5}}</h3></td></tr>
                    <tr><td>DATE FROM :</td><td style="position:relative;top:10px;"><h3>{{$body6}}</h3></td></tr>
                    <tr><td>DATE TO :</td><td style="position:relative;top:10px;"><h3>{{$body7}}</h3></td></tr>
                    <tr><td>DAYS :</td><td style="position:relative;top:10px;"><h3>{{$body8}}</h3></td></tr>
                    <tr><td>REASON :</td><td style="position:relative;top:10px;"><h3>{{$body9}}</h3></td></tr>
                    
                    <br>
                    	<tr><td style="color: red;">Regards :</td></tr>
                    	<tr><td><h3><br>{{$body1}}</h3></td></tr>
                        <tr><td><a href="http://localhost/infysky_modules/approve?id={{$body10}}&approve={{$body2}}&days={{$body8}}&leaveType={{$body5}}"><button type="button" style="font-weight: 600;">Approve Leave</button></a></td><td><a href="http://localhost/infysky_modules/reject?id={{$body10}}&approve={{$body2}}&days={{$body8}}&leaveType={{$body5}}"><button type="button" style="font-weight: 600;">Reject Leave</button></a></td></tr>
                </table>
    </div>
</div>