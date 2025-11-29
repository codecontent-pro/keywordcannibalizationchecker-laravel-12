<script setup lang="ts">
import AuthenticatedSessionController from '@/actions/App/Http/Controllers/Auth/AuthenticatedSessionController';
import InputError from '@/components/InputError.vue';
import TextLink from '@/components/TextLink.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthBase from '@/layouts/AuthLayout.vue';
import { register } from '@/routes';
import { request } from '@/routes/password';
import { Form, Head } from '@inertiajs/vue3';
import { LoaderCircle } from 'lucide-vue-next';

defineProps<{
    status?: string;
    canResetPassword: boolean;
}>();
</script>

<template>
    <AuthBase
        title="Log in to your account"
        description="Enter your email and password below to log in"
    >
        <Head title="Log in" />

        <div
            v-if="status"
            class="mb-4 text-center text-sm font-medium text-green-600"
        >
            {{ status }}
        </div>

        <Form
            v-bind="AuthenticatedSessionController.store.form()"
            :reset-on-success="['password']"
            v-slot="{ errors, processing }"
            class="flex flex-col gap-6"
        >
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input
                        id="email"
                        type="email"
                        name="email"
                        required
                        autofocus
                        :tabindex="1"
                        autocomplete="email"
                        placeholder="email@example.com"
                    />
                    <InputError :message="errors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password">Password</Label>
                        <TextLink
                            v-if="canResetPassword"
                            :href="request()"
                            class="text-sm"
                            :tabindex="5"
                        >
                            Forgot password?
                        </TextLink>
                    </div>
                    <Input
                        id="password"
                        type="password"
                        name="password"
                        required
                        :tabindex="2"
                        autocomplete="current-password"
                        placeholder="Password"
                    />
                    <InputError :message="errors.password" />
                </div>

                <div class="flex items-center justify-between">
                    <Label for="remember" class="flex items-center space-x-3">
                        <Checkbox id="remember" name="remember" :tabindex="3" />
                        <span>Remember me</span>
                    </Label>
                </div>

                <Button
                    type="submit"
                    class="mt-4 w-full"
                    :tabindex="4"
                    :disabled="processing"
                    data-test="login-button"
                >
                    <LoaderCircle
                        v-if="processing"
                        class="h-4 w-4 animate-spin"
                    />
                    Log in
                </Button>

                <button
                    onclick="window.location.href='/auth/google'"
                    class="w-full flex items-center justify-center gap-3 px-4 py-3 
                        border border-gray-300 dark:border-gray-700 
                        rounded-xl shadow-sm 
                        hover:bg-gray-100 dark:hover:bg-gray-800 
                        active:bg-gray-200 dark:active:bg-gray-700
                        transition-all duration-200 
                        text-gray-700 dark:text-gray-200
                        font-medium text-sm"
                >
                    <svg class="h-5 w-5" viewBox="0 0 24 24">
                        <path fill="#EA4335" d="M12 10.2v3.6h5.1c-.2 1.2-.9 2.6-2.1 3.5l3.4 2.7c2-1.8 3.2-4.5 3.2-7.6 0-.7-.1-1.4-.2-2H12z"></path>
                        <path fill="#34A853" d="M6.5 14.3c-.3-.9-.5-1.9-.5-2.8s.2-1.9.5-2.8L3 5.9A11.9 11.9 0 0 0 0 11.5c0 1.9.4 3.7 1.2 5.4l5.3-2.6z"></path>
                        <path fill="#FBBC05" d="M12 4.7c1.4 0 2.6.5 3.6 1.4l2.7-2.7A11.8 11.8 0 0 0 12 .5C7.3.5 3.3 3.2 1.2 7.2l5.3 2.6C7.3 6.6 9.4 4.7 12 4.7z"></path>
                        <path fill="#4285F4" d="M12 23.5c3 0 5.5-1 7.3-2.7l-3.4-2.7c-1 .7-2.3 1.2-3.9 1.2-2.5 0-4.7-1.8-5.5-4.2L1.2 16.9A11.9 11.9 0 0 0 12 23.5z"></path>
                    </svg>

                    Continue with Google
                </button>

            </div>

            <div class="text-center text-sm text-muted-foreground">
                Don't have an account?
                <TextLink :href="register()" :tabindex="5">Sign up</TextLink>
            </div>
        </Form>
    </AuthBase>
</template>
