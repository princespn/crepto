<template>
    <div>
      <h2>Login Page</h2>
      <button @click="login">Login</button>
    </div>
  </template>
  
  <script setup>
  const login = () => {
      localStorage.setItem("token", "123456");
      window.location.href = "/dashboard";
  };
  </script>
  