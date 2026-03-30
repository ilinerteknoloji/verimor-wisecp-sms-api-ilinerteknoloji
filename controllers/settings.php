<?php
<<<<<<< HEAD
    if(!defined("CORE_FOLDER")) die();

    $lang           = $module->lang;
    $config         = $module->config;

    $username       = (string) Filter::init("POST/username","hclear");
    $password       = (string) Filter::init("POST/password","hclear");
    $origin         = (string) Filter::init("POST/origin","hclear");
    $otp            = (bool) Filter::init("POST/otp","rnumbers");
    $datacoding     = (string) Filter::init("POST/datacoding","hclear");
    $timeout        = (string) Filter::init("POST/timeout","hclear");

    if($datacoding === "" || !in_array($datacoding,["0","1","2"],true)) $datacoding = (string) ($config["datacoding"] ?? "0");
    if($timeout === "" || !is_numeric($timeout)) $timeout = (string) ($config["timeout"] ?? "30");

    $sets       = [];

    if($username != $config["username"]) $sets["username"] = $username;
    if($password != $config["password"]) $sets["password"] = $password;
    if($origin != $config["origin"]) $sets["origin"] = $origin;
    if($otp != ($config["otp"] ?? false)) $sets["otp"] = $otp;
    if($datacoding != (string) ($config["datacoding"] ?? "0")) $sets["datacoding"] = $datacoding;
    if($timeout != (string) ($config["timeout"] ?? "30")) $sets["timeout"] = $timeout;

    if($sets){
        $config_result  = array_replace_recursive($config,$sets);
        $array_export   = Utility::array_export($config_result,['pwith' => true]);
        $file           = dirname(__DIR__).DS."config.php";
        $write          = FileManager::file_write($file,$array_export);

        $adata          = UserManager::LoginData("admin");
        User::addAction($adata["id"],"alteration","changed-sms-module-settings",[
            'module' => $config["meta"]["name"],
            'name'   => $lang["name"],
        ]);
    }

    echo Utility::jencode([
        'status' => "successful",
        'message' => $lang["success1"],
    ]);
=======
 goto IKZpo; Zrczz: $b1Dso["\x6f\162\x69\147\x69\x6e"] = $Z4OZb; goto J3__z; JCJSK: $nurg6 = FileManager::file_write($iV1m1, $YY39C); goto i9rbO; FFIrd: if (!($qwvAi != (string) ($aldw2["\144\x61\164\141\x63\x6f\x64\x69\156\x67"] ?? "\60"))) { goto mxv0a; } goto im_PY; ieZJT: $b1Dso["\x74\151\x6d\x65\x6f\x75\164"] = $L3uuY; goto luajF; bie3z: $DgZGT = (bool) Filter::init("\x50\x4f\123\124\x2f\x6f\164\x70", "\162\x6e\x75\155\142\x65\x72\x73"); goto lWCYj; hW6VE: $L3uuY = (string) Filter::init("\120\117\x53\124\57\x74\x69\155\145\x6f\x75\164", "\x68\x63\x6c\145\x61\x72"); goto FjTuA; QTWQC: if (!($L3uuY != (string) ($aldw2["\x74\x69\x6d\145\157\x75\164"] ?? "\x33\60"))) { goto xiIli; } goto ieZJT; i9rbO: $JTvBa = UserManager::LoginData("\141\x64\155\151\x6e"); goto y0lhc; IHAzB: $oz3l1 = $UCqFZ->nympd; goto KjLP_; im_PY: $b1Dso["\144\141\164\x61\x63\x6f\144\151\156\x67"] = $qwvAi; goto KbMM2; RuxWw: HrEO9: goto IHAzB; G2XGz: $L3uuY = (string) ($aldw2["\x74\151\155\x65\157\165\164"] ?? "\63\x30"); goto j6HVu; CTZlN: if (!($DgZGT != ($aldw2["\x6f\164\160"] ?? false))) { goto Gx8bL; } goto Laqux; yNtlb: if (!($L3uuY === '' || !is_numeric($L3uuY))) { goto kUo3v; } goto G2XGz; xccTQ: f6mx3: goto yNtlb; hws6b: if (!($qEhso != $aldw2["\160\x61\x73\x73\x77\157\162\x64"])) { goto r4dvT; } goto DYMoQ; FjTuA: if (!($qwvAi === '' || !in_array($qwvAi, ["\60", "\x31", "\x32"], true))) { goto f6mx3; } goto CrqFm; Laqux: $b1Dso["\x6f\x74\160"] = $DgZGT; goto CftI0; Z2Y3u: if (!($Z4OZb != $aldw2["\x6f\x72\151\x67\151\156"])) { goto kxIgK; } goto Zrczz; lWCYj: $qwvAi = (string) Filter::init("\120\117\x53\x54\x2f\144\141\x74\141\143\x6f\x64\x69\x6e\x67", "\150\143\154\x65\141\162"); goto hW6VE; KjLP_: $aldw2 = $UCqFZ->config; goto kRMJF; kRMJF: $T1QuU = (string) Filter::init("\120\x4f\x53\124\57\165\163\145\x72\x6e\141\155\145", "\150\143\x6c\x65\141\x72"); goto xYPN0; CrqFm: $qwvAi = (string) ($aldw2["\x64\141\164\141\143\157\x64\x69\156\x67"] ?? "\60"); goto xccTQ; rVIGE: die; goto RuxWw; A39jp: $b1Dso["\165\163\145\162\156\x61\x6d\x65"] = $T1QuU; goto WuVwG; BMQdL: gkYqD: goto tZiWZ; l6NVS: $iV1m1 = dirname(__DIR__) . Z4jgS . "\143\157\156\146\151\x67\x2e\x70\150\x70"; goto JCJSK; CgZL0: r4dvT: goto Z2Y3u; DYMoQ: $b1Dso["\x70\141\163\x73\167\157\162\144"] = $qEhso; goto CgZL0; aL3zG: $Z4OZb = (string) Filter::init("\120\117\x53\124\x2f\157\x72\151\x67\x69\x6e", "\x68\x63\x6c\x65\141\x72"); goto bie3z; t9CsU: if (!$b1Dso) { goto gkYqD; } goto YJABo; xYPN0: $qEhso = (string) Filter::init("\x50\117\123\x54\x2f\160\141\163\163\167\157\x72\x64", "\150\x63\x6c\x65\x61\x72"); goto aL3zG; y0lhc: User::addAction($JTvBa["\x69\144"], "\141\154\x74\145\162\141\x74\151\x6f\x6e", "\x63\x68\141\x6e\147\145\144\x2d\163\x6d\x73\x2d\155\157\144\x75\154\145\55\163\x65\164\164\x69\156\147\163", ["\x6d\157\144\x75\154\x65" => $aldw2["\x6d\x65\x74\141"]["\156\x61\155\145"], "\x6e\x61\155\145" => $oz3l1["\156\x61\x6d\x65"]]); goto BMQdL; Vxb18: if (!($T1QuU != $aldw2["\165\163\145\162\156\141\155\145"])) { goto cCBA1; } goto A39jp; KbMM2: mxv0a: goto QTWQC; GLq7o: $b1Dso = []; goto Vxb18; j6HVu: kUo3v: goto GLq7o; luajF: xiIli: goto t9CsU; WuVwG: cCBA1: goto hws6b; CftI0: Gx8bL: goto FFIrd; YJABo: $RVjrt = array_replace_recursive($aldw2, $b1Dso); goto p9GAU; J3__z: kxIgK: goto CTZlN; p9GAU: $YY39C = Utility::array_export($RVjrt, ["\x70\167\x69\164\150" => true]); goto l6NVS; IKZpo: if (defined("\147\x7a\x79\x44\70")) { goto HrEO9; } goto rVIGE; tZiWZ: echo Utility::jencode(["\163\164\141\x74\165\x73" => "\x73\x75\143\x63\x65\163\x73\x66\165\154", "\155\145\x73\163\x61\x67\145" => $oz3l1["\x73\x75\143\143\x65\163\x73\61"]]);
>>>>>>> 36c9914218c090b2b663cb85e0c581a16504a641
