<?php
    if(!defined("CORE_FOLDER")) die();
    $LANG       = $module->lang;
    $CONFIG     = $module->config;
?>
<form action="<?php echo Controllers::$init->getData("links")["controller"]; ?>" method="post" id="VerimorSettings">
    <input type="hidden" name="operation" value="module_controller">
    <input type="hidden" name="module" value="Verimor">
    <input type="hidden" name="controller" value="settings">

    <div class="formcon">
        <div class="yuzde30"><?php echo $LANG["username"]; ?></div>
        <div class="yuzde70">
            <input type="text" name="username" value="<?php echo $CONFIG["username"]; ?>">
            <span class="kinfo"><?php echo $LANG["username-desc"]; ?></span>
        </div>
    </div>

    <div class="formcon">
        <div class="yuzde30"><?php echo $LANG["password"]; ?></div>
        <div class="yuzde70">
            <input type="password" name="password" value="<?php echo $CONFIG["password"]; ?>">
            <span class="kinfo"><?php echo $LANG["password-desc"]; ?></span>
        </div>
    </div>

    <div class="formcon">
        <div class="yuzde30"><?php echo $LANG["origin-name"]; ?></div>
        <div class="yuzde70">
            <input type="text" name="origin" value="<?php echo $CONFIG["origin"]; ?>">
            <span class="kinfo"><?php echo $LANG["origin-name-desc"]; ?></span>
        </div>
    </div>

    <div class="formcon">
        <div class="yuzde30"><?php echo $LANG["datacoding"]; ?></div>
        <div class="yuzde70">
            <select name="datacoding">
                <option value="0"<?php echo ((string)($CONFIG["datacoding"] ?? "0") == "0") ? ' selected' : ''; ?>><?php echo $LANG["datacoding-0"]; ?></option>
                <option value="1"<?php echo ((string)($CONFIG["datacoding"] ?? "0") == "1") ? ' selected' : ''; ?>><?php echo $LANG["datacoding-1"]; ?></option>
                <option value="2"<?php echo ((string)($CONFIG["datacoding"] ?? "0") == "2") ? ' selected' : ''; ?>><?php echo $LANG["datacoding-2"]; ?></option>
            </select>
            <span class="kinfo"><?php echo $LANG["datacoding-desc"]; ?></span>
        </div>
    </div>

    <div class="formcon">
        <div class="yuzde30"><?php echo $LANG["timeout"]; ?></div>
        <div class="yuzde70">
            <input type="number" min="5" max="120" name="timeout" value="<?php echo $CONFIG["timeout"] ?? "30"; ?>">
            <span class="kinfo"><?php echo $LANG["timeout-desc"]; ?></span>
        </div>
    </div>

    <div class="formcon">
        <div class="yuzde30">OTP ile Gönderim</div>
        <div class="yuzde70">
            <input<?php echo ($CONFIG["otp"] ?? false) ? ' checked' : ''; ?> type="checkbox" name="otp" value="1" id="verimor_otp" class="checkbox-custom">
            <label class="checkbox-custom-label" for="verimor_otp"><span class="kinfo">Doğrulama SMS'lerinde normal gönderim akışı kullanılır. Bu seçenek sadece WISECP bildirim şablon ayrımı için tutulur.</span></label>
        </div>
    </div>

    <div class="formcon">
        <div class="yuzde30"><?php echo $LANG["balance-info"]; ?></div>
        <div class="yuzde70" id="Verimor_get_credit"><?php echo $LANG["balance-info-desc"]; ?></div>
    </div>
	<p>Verimor SMS Modülü <b><a href="https://ilinerteknoloji.com">IlinerTeknoloji</a></b> tarafından ücretsiz olarak son kullanıcı için geliştirilmiştir.</p>
    <div style="float:right;" class="guncellebtn yuzde30"><a id="Verimor_submit" href="javascript:void(0);" class="yesilbtn gonderbtn"><?php echo $LANG["save-button"]; ?></a></div>
</form>
<script type="text/javascript">
    var value       = $("#Verimor_get_credit").html();
    var loadBalanceVerimor = false;

    $(document).ready(function(){

        $("#Verimor_get_credit").html(window.value.replace("{credit}",'<?php echo ___("needs/loading-element"); ?>'));

        setInterval(function(){
            var display = $("#module-Verimor").css("display");
            if(display != "none"){
                if(!loadBalanceVerimor){

                    var request = MioAjax({
                        action:window.location.href,
                        method:"POST",
                        data:{
                            operation:"module_controller",
                            module:"Verimor",
                            controller:"get-credit"
                        }
                    },true,true);

                    request.done(function(result){
                        verimor_get_credit(result);
                    });
                    loadBalanceVerimor = true;
                }
            }
        },300);

        $("#Verimor_submit").click(function(){
            MioAjaxElement($(this),{
                waiting_text:waiting_text,
                progress_text:progress_text,
                result:"VerimorSettings_handler",
            });
        });
    });

    function verimor_get_credit(result) {
        if(result != ''){
            var solve = getJson(result);
            if(solve !== false){
                $("#Verimor_get_credit").html(window.value.replace("{credit}",solve.credit));

            }else
                console.log(result);
        }
    }

    function VerimorSettings_handler(result){
        if(result != ''){
            var solve = getJson(result);
            if(solve !== false){
                if(solve.status == "error"){
                    if(solve.for != undefined && solve.for != ''){
                        $("#VerimorSettings "+solve.for).focus();
                        $("#VerimorSettings "+solve.for).attr("style","border-bottom:2px solid red; color:red;");
                        $("#VerimorSettings "+solve.for).change(function(){
                            $(this).removeAttr("style");
                        });
                    }
                    if(solve.message != undefined && solve.message != '')
                        alert_error(solve.message,{timer:5000});
                }else if(solve.status == "successful")
                    alert_success(solve.message,{timer:2500});
            }else
                console.log(result);
        }
    }
</script>
