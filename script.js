function setBg(color){
  document.documentElement.style.setProperty('--bg1', color);
  document.documentElement.style.setProperty('--bg2', color);
  localStorage.setItem('bg', color);
}

window.onload = () => {
  let bg = localStorage.getItem('bg');
  if(bg){
    document.documentElement.style.setProperty('--bg1', bg);
    document.documentElement.style.setProperty('--bg2', bg);
  }
}
