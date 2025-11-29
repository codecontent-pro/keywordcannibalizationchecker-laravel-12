<?php
// YourModule/Repositories/Contracts/SubscriptionRepositoryInterface.php
namespace Subscription\Repositories\Contracts;

interface SubscriptionRepositoryInterface
{
    public function createSubscription($user, $plan, $paymentMethod);
    public function updateSubscription($user, $subscriptionId, $newPlan);
    public function cancelSubscription($user, $subscriptionId);
    public function resumeSubscription($user, $subscriptionId);
}
