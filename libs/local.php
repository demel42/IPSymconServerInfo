<?php

declare(strict_types=1);

trait ServerInfoLocalLib
{
    private function GetFormStatus()
    {
        $formStatus = $this->GetCommonFormStatus();

        return $formStatus;
    }

    public static $STATUS_INVALID = 0;
    public static $STATUS_VALID = 1;
    public static $STATUS_RETRYABLE = 2;

    private function CheckStatus()
    {
        switch ($this->GetStatus()) {
            case IS_ACTIVE:
                $class = self::$STATUS_VALID;
                break;
            default:
                $class = self::$STATUS_INVALID;
                break;
        }

        return $class;
    }

    // Definition der Variablenprofile des Moduls (auch Grundlage der Darstellungen)
    private function ModuleVarProfile(string $ident)
    {
        switch ($ident) {
            case 'ServerInfo.Duration':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' sec',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'ServerInfo.Frequency':
                $def = [
                    'varType'      => VARIABLETYPE_INTEGER,
                    'suffix'       => ' MHz',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'ServerInfo.MB':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' MB',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'ServerInfo.GB':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' GB',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'ServerInfo.Load':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => '',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 2,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'ServerInfo.Temperature':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' °C',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 0,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            case 'ServerInfo.Usage':
                $def = [
                    'varType'      => VARIABLETYPE_FLOAT,
                    'suffix'       => ' %',
                    'min'          => 0,
                    'max'          => 0,
                    'stepSize'     => 0,
                    'digits'       => 1,
                    'icon'         => '',
                    'associations' => [],
                ];
                break;
            default:
                $def = false;
                break;
        }
        return $def;
    }

    private function ModuleVarProfileNames()
    {
        return [
            'ServerInfo.Duration',
            'ServerInfo.Frequency',
            'ServerInfo.MB',
            'ServerInfo.GB',
            'ServerInfo.Load',
            'ServerInfo.Temperature',
            'ServerInfo.Usage',
        ];
    }

    private function InstallVarProfiles(bool $reInstall = false)
    {
        if ($reInstall) {
            $this->SendDebug(__FUNCTION__, 'reInstall=' . $this->bool2str($reInstall), 0);
        }

        $idents = $this->ModuleVarProfileNames();
        foreach ($idents as $ident) {
            $def = $this->ModuleVarProfile($ident);
            $this->CreateVarProfile($ident, $def['varType'], $def['suffix'], $def['min'], $def['max'], $def['stepSize'], $def['digits'], $def['icon'], $def['associations'], $reInstall);
        }
    }

    // Darstellung statt Variablenprofil (aufgerufen von CommonMaintainVariable(), nur wenn Darstellungen gewählt sind)
    private function ModuleMaintainVariable(string $ident, string $profile, bool $withAction)
    {
        // Speichergrößen abgestuft (B/KB/MB/GB/TB, Faktor 1024), unabhängig von der Einheit der Variable
        switch ($profile) {
            case 'ServerInfo.Duration':
                // Sekunden als Dauer (s, min, h, d)
                return $this->DurationPresentation('s', 'd');
            case 'ServerInfo.MB':
                return $this->ScaledValuePresentation('B', 2, 1024, ['', 'K', 'M', 'G', 'T'], [0, 1]);
            case 'ServerInfo.GB':
                return $this->ScaledValuePresentation('B', 3, 1024, ['', 'K', 'M', 'G', 'T'], [0, 1]);
            default:
                break;
        }

        $def = $this->ModuleVarProfile($profile);
        if ($def == false) {
            return null;
        }
        return $this->VarProfile2Presentation($def, $withAction);
    }

    public static $UNIT_MB = 1;
    public static $UNIT_GB = 2;

    private function UnitMapping()
    {
        return [
            self::$UNIT_MB => [
                'caption' => 'MB',
                'varprof' => 'ServerInfo.MB',
            ],
            self::$UNIT_GB => [
                'caption' => 'GB',
                'varprof' => 'ServerInfo.GB',
            ],
        ];
    }

    private function UnitAsOptions()
    {
        $maps = $this->UnitMapping();
        $opts = [];
        foreach ($maps as $u => $e) {
            $opts[] = [
                'caption' => $e['caption'],
                'value'   => $u,
            ];
        }
        return $opts;
    }

    private function Unit2String($unit)
    {
        $maps = $this->UnitMapping();
        if (isset($maps[$unit])) {
            $ret = $this->Translate($maps[$unit]['caption']);
        } else {
            $ret = $this->Translate('Unknown unit') . ' ' . $unit;
        }
        return $ret;
    }

    private function Unit2Factor($unit)
    {
        $maps = $this->UnitMapping();
        if (isset($maps[$unit])) {
            $ret = pow(1024, $unit);
        } else {
            $ret = 1;
        }
        return $ret;
    }

    private function Unit2Varprof($unit)
    {
        $maps = $this->UnitMapping();
        if (isset($maps[$unit])) {
            $ret = $maps[$unit]['varprof'];
        } else {
            $ret = '';
        }
        return $ret;
    }
}
