<?php
function dnfParam((A&B)|null $x) : void
{
}

function dnfReturn() : (A&B)|null
{
}

class DnfTypes
{
    const (A&B)|null FOO = null;

    public (A&B)|null $prop;

    public static (A&B)|null $static;

    public (A&B)|null $hooked {
        set((A&B)|null $value) {
        }
    }

    public function __construct(private (A&B)|null $promoted)
    {
    }

    public function multiple(C|(A&B) $x, (A&B)|(C&D) $y) : void
    {
    }

    public function longDnf(
        (AlphaInterfaceName&BetaInterfaceName&DeltaInterface)|GammaImplementation $p,
    ) : void
    {
    }

    public function veryLongDnf(
        (AlphaInterfaceNameHere&BetaInterfaceNameHere&DeltaInterfaceNameHere)|GammaImplementationName $p,
    ) : void
    {
    }
}
