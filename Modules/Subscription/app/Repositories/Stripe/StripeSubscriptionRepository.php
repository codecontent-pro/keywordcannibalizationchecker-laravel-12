<?php
// YourModule/Repositories/Stripe/StripeSubscriptionRepository.php
namespace Subscription\Repositories\Stripe;

use Subscription\Repositories\Contracts\SubscriptionRepositoryInterface;

class StripeSubscriptionRepository implements SubscriptionRepositoryInterface
{
    public function createSubscription($user, $plan, $paymentMethod)
    {
        return $user->newSubscription('default', $plan)
                    ->create($paymentMethod);
    }
    
    public function updateSubscription($user, $subscriptionId, $newPlan)
    {
        return $user->subscription($subscriptionId)->swap($newPlan);
    }
    
    public function cancelSubscription($user, $subscriptionId)
    {
        return $user->subscription($subscriptionId)->cancel();
    }
    
    public function resumeSubscription($user, $subscriptionId)
    {
        return $user->subscription($subscriptionId)->resume();
    }
}
