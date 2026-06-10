<?php

class ChangeApprovalSchemeMgmt extends AbstractApplicationObjectExtension
{
    static $aReentrance = array();

    public function OnDBUpdate($oObject, $oChange = null)
    {
        if (!($oObject instanceof Change)) return;

        $sState = $oObject->GetState();
        $sKey   = get_class($oObject) . '->' . $oObject->GetKey();

        if ($sState !== 'assigned') return;
        if (isset(self::$aReentrance[$sKey])) return;

        $sClass   = get_class($oObject);
        $oRuleSet = new DBObjectSet(
            DBObjectSearch::FromOQL("SELECT ApprovalRule WHERE apply_to_change LIKE :pattern"),
            [], ['pattern' => '%|' . $sClass . '|%']
        );
        if ($oRuleSet->Count() === 0) return;

        $oOngoing = new DBObjectSet(
            DBObjectSearch::FromOQL(
                "SELECT ApprovalScheme WHERE status = 'ongoing' AND obj_class = :cls AND obj_key = :key"
            ),
            [], ['cls' => $sClass, 'key' => $oObject->GetKey()]
        );
        if ($oOngoing->Count() > 0) return;

        $iSupervisorId = (int)$oObject->Get('supervisor_id');
        if ($iSupervisorId <= 0) {
            $oFresh = MetaModel::GetObject($sClass, $oObject->GetKey(), false, true);
            $iSupervisorId = $oFresh ? (int)$oFresh->Get('supervisor_id') : 0;
        }
        if ($iSupervisorId <= 0) return;
        
        self::$aReentrance[$sKey] = true;

        $sClassCopy = $sClass;
        $iKeyCopy   = $oObject->GetKey();
        $sKeyCopy   = $sKey;

        register_shutdown_function(function() use ($sClassCopy, $iKeyCopy, $sKeyCopy) {
            try {
                $oFreshObject = MetaModel::GetObject($sClassCopy, $iKeyCopy, false, true);
                if (!$oFreshObject) return;
                if ($oFreshObject->GetState() !== 'assigned') return;

                $oOngoing2 = new DBObjectSet(
                    DBObjectSearch::FromOQL(
                        "SELECT ApprovalScheme WHERE status = 'ongoing' AND obj_class = :cls AND obj_key = :key"
                    ),
                    [], ['cls' => $sClassCopy, 'key' => $iKeyCopy]
                );
                if ($oOngoing2->Count() > 0) return;

                $oFreshObject->ApplyStimulus('ev_waiting_supervisor_approval');
                $oFreshObject->DBUpdate();

            } catch (Exception $e) {
                IssueLog::Warning('[change-approval] shutdown push failed: ' . $e->getMessage());
            } finally {
                unset(ChangeApprovalSchemeMgmt::$aReentrance[$sKeyCopy]);
            }
        });
    }

}

class ChangeApprovalSchemeUIExtension implements iPageUIExtension
{
    public function GetBannerHtml(iTopWebPage $oPage) { return ''; }

    public function GetNorthPaneHtml(iTopWebPage $oPage) 
    { 
        $oPage->add_linked_script(utils::GetAbsoluteUrlAppRoot().'env-production/approval-process-change-mgmt/assets/js/script.js');
        return ''; 
    }
    public function GetSouthPaneHtml(iTopWebPage $oPage) { return ''; }
}

class ChangeApprovalMenuExtension implements iPopupMenuExtension
{
    public static function EnumItems($iMenuId, $param)
    {
        return ApprovalScheme::GetPopMenuItems($iMenuId, $param, 'Change');
    }
}