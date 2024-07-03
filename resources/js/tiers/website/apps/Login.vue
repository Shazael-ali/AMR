<script setup lang="ts">
import Login from "@/components/LoginFrontend.vue";
import { metadata } from "@/lib/metadata";
</script>
<template>
  <div class="client-login-box">
    <h1>Welcome User</h1>
    <p class="subtitle">Please login using your credentials</p>
    <div class="form-body">
      <Login />
    </div>
    <p class="signup">Don't have an account yet? <b><a :href="metadata()?.url?.base.absolute + '/signup'">Sign up
          now</a></b></p>
    <p class="signup">Forgot Your Password? <b><a :href="metadata()?.url?.base.absolute + '/forgotpassword'">Forgot
          password</a></b></p>
  </div>
</template>
