
<div class="col-xs-12 no-padding-left" id="payment_slip_data" style="margin:30px; margin-top: 50px; line-height: 2.5;">
    <div class="tinyMceLetter" name="job_application" id="job_application" >
        
        <br>
        <br>
        <br>
        
        <table border="0" style="width: 100%;">

            <tr>
                <td style="width: 20%;">Issue Date </td>
                <td>: {{ date('d-F-Y') }} </td>
            </tr>
            <tr>
                <td colspan="2"><br></td>
            </tr>
            <tr>
                <td style="width: 20%;">Employee ID</td>
                <td>: <span id="letter_id"></span></td>
            </tr>
            <tr>
                <td style="width: 20%;">Employee Name</td>
                <td>: <span id="letter_name"></span></td>
            </tr>
            <tr>
                <td style="width: 20%;">Designation</td>
                <td>: <span id="letter_designation"></span></td>
            </tr>
            
            <tr>
                <td style="width: 20%;">Department</td>
                <td>: <span id="letter_department"></span></td>
            </tr>
            <tr>
                <td style="width: 20%;">Date of Join</td>
                <td>: <span id="letter_doj"></span></td>
            </tr>
            <tr>
                <td colspan="2"><br></td>
            </tr>
            <tr>
                <td style="width: 20%;"><strong>Subject</strong></td>
                <td>: <strong>Salary Enhancement <span id="pro_head"></span> (<span id="inType"></span>). </strong></td>
            </tr>
        </table>
        
        <br>
        <p id="dear_name" style="text-transform:capitalize"> </p>

        <p style="">We have been keeping a close eye on your performance & we are pleased with the result. Your accomplishments have been integrated to our success & we deeply appreciated that.<br><br>
        We would like to express our gratitude by awarding you a salary increase of <strong id="increment_amount" style="text-transform:capitalize"></strong> <strong id="pro_designation"></strong>. Your present Gross salary will be <strong id="grand_salary"></strong>/- with effective from <strong id="effective_date"></strong>. This is the least we can do to acknowledge your hard work & commitment. </p>

        <br>
        <div class="salary-break-down" style="margin-left: 25%;">
            <div class="salary-head">
                <p><b>Salary Break Down:</b></p>
            </div>
            <table border="0" >
                <tr>
                    <td style="width: 50%;">Basic </td>
                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="basic" class="text-right"></span> </p></td>
                </tr>
                <tr>
                    <td style="width: 50%;">House Rent </td>
                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="house_rent" class="text-right"></span></p></td>
                </tr>
                <tr>
                    <td style="width: 50%;">Food Allowance </td>
                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="food_allowance" class="text-right"></span></p></td>
                </tr>
                <tr>
                    <td style="width: 50%;">Medical Allowance </td>
                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="medical_allowance" class="text-right"></span></p></td>
                </tr>
                <tr>
                    <td style="width: 50%;">Conveyance Allowance </td>
                    <td><p style="display:flex; justify-content:space-between;width: 60px;">: <span id="conveyance_allowance" class="text-right"></span></p></td>
                </tr>
                <tr>
                    <td colspan="2"><hr></td>
                </tr>
                <tr>
                    <td style="width: 50%;"><b>Grand Total </b></td>
                    <td><p style="display:flex; justify-content:space-between;width: 60px; font-weight:bold;">: <span id="grand_total" style=" text-align:right !important;" ></span></p></td>
                </tr>
                <tr>
                    <td style="width: 50%;"><b>In word </b></td>
                    <td><p style="display:flex; justify-content:space-between;font-weight:bold;">:&nbsp; &nbsp; &nbsp; <span id="salary_inword" style="text-transform:capitalize"></span></p></td>
                </tr>
            </table>
        </div>

        <br>
        <br>
        <p> You are entitling to have all the benefits as admissible under service rules & regulation of the company. </p>

        <br>
        <p>We wish you a prosperous career with the company & trust that you will continue to work hard to improve your efficiency in your assignment. <b>Congratulation</b> & keep the spirit up.</p>

        <br>
        <h2><strong>Sincerely Yours,</strong></h2>

        <br>
        <br>
        ------------------------------------
        <p id="admin_name"></p>
        <br>
        <p>
        <b id="admin_deg"></b> <b id="admin_depart">(HR, Admin & Compliance)</b>
        </p>
        <p> <b>MBM Group</b> </p>
        <br>
        <br>
        
        <p>Copy</p>
        <p>Personal file.</p>
        <p>Finance & Accounts.</p>
        <br>
        <small>“This Letter is highly confidential & sharing the information with others will be considered as Misconduct.”</small>
    </div>
</div>