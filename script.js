const logintab= document.querySelector('.login-tab')
const signuptab= document.querySelector('.signup-tab')
const loginForm= document.querySelector('.login-form')
const signupForm= document.querySelector('.signup-form')
const ACTIVE = 'active-form'

logintab.addEventListener('click', () => {
  if (loginForm.classList.contains(ACTIVE)){
          logintab.style.border='1px solid rgb(255, 9 ,9)';
    return;  
} 

      logintab.style.border='1px solid rgb(255, 9 ,9)';
       signuptab.style.border='2px solid rgba(128, 128, 128, 0.184)'
  loginForm.classList.add(ACTIVE);
  signupForm.classList.remove(ACTIVE);
});

signuptab.addEventListener('click', () => {
  if (signupForm.classList.contains(ACTIVE)) 
  {
      signuptab.style.border='1px solid rgb(255, 9 ,9)';
        return;  
        
    }
        signuptab.style.border='1px solid rgb(255, 9 ,9)';
        logintab.style.border='2px solid rgba(128, 128, 128, 0.184)'
  signupForm.classList.add(ACTIVE);
  loginForm.classList.remove(ACTIVE);
});