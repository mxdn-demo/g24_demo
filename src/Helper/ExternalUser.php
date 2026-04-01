<?php

namespace App\Helper;

class ExternalUser
{
    private $mode = 'inner';
    public function __construct(private $userName = null, private $userId = null, private $externalType = null, private $internalUser = null)
    {
        if ($this->internalUser !== null) {
            $this->mode = 'inner';
        }
        if ($this->userName !== null && $this->userId  !== null  && $this->externalType  !== null ) {
            $this->mode = 'external';
        }
    }

    /**
     * @return mixed
     */
    public function getUserName()
    {
        return $this->userName;
    }

    /**
     * @param mixed $userName
     */
    public function setUserName($userName): void
    {
        $this->userName = $userName;
    }

    /**
     * @return mixed
     */
    public function getUserId()
    {
        return $this->userId;
    }

    /**
     * @param mixed $userId
     */
    public function setUserId($userId): void
    {
        $this->userId = $userId;
    }

    /**
     * @return mixed
     */
    public function getExternalType()
    {
        return $this->externalType;
    }

    /**
     * @param mixed $externalType
     */
    public function setExternalType($externalType): void
    {
        $this->externalType = $externalType;
    }

    /**
     * @return mixed
     */
    public function getInternalUser()
    {
        return $this->internalUser;
    }

    /**
     * @param mixed $internalUser
     */
    public function setInternalUser($internalUser): void
    {
        $this->internalUser = $internalUser;
    }

    public function isExternal()
    {
        return $this->mode == 'external';
    }
}
