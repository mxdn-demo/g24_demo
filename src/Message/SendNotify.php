<?php

namespace App\Message;

use App\Dto\Notify\Params;
use App\Entity\Company;
use Symfony\Component\Security\Core\User\UserInterface;

final class SendNotify
{
    /*
     * Add whatever properties and methods you need
     * to hold the data for this message class.
     */

    // public function __construct(
    //     public readonly string $name,
    // ) {
    // }

    public function __construct(public readonly Company|UserInterface $companyOrUser, public readonly string $type, public readonly Params $params)
    {
    }
}
