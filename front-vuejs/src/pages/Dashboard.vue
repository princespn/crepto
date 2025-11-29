<template>
    <div>
      <h2>Dashboard (Protected)</h2>
      <button @click="logout">Logout</button>
    </div>
  </template>
  
  <script setup>
  const logout = () => {
    localStorage.removeItem("token");
    window.location.href = "/login";
  };
  </script>
  