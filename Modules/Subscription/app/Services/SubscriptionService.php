<?php
// YourModule/Services/SubscriptionService.php
namespace Subscription\Services;

use Subscription\Repositories\Contracts\SubscriptionRepositoryInterface;

class SubscriptionService
{
    protected $repository;

    public function __construct(SubscriptionRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }
    
    public function create($user, $plan, $paymentMethod)
    {
        return $this->repository->createSubscription($user, $plan, $paymentMethod);
    }
    
    // Define other methods like update, cancel, resume
}
