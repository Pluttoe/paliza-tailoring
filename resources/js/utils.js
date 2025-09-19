import { disabled, toast } from "./function";

export async function request(
  url, 
  onSuccess,  
  data, 
  type,
  button = null, 
  headers = {}
){
  const options = {
    method: 'POST',
    body: null,
    headers: {}
  }

  try {
    const response = await fetch(url, {...options, body: data, headers: headers});

    if (!response.ok) {
      return
    }
    
    if (button !== null) {
      disabled(button, 'enabled');
    }

    const responseData = await response.json();
  
    if(type === "auth" && responseData.type === "success"){
      location.href = responseData.message;
      return
    }
    
    if(type === "fetch" && responseData.type === "success"){
      onSuccess(responseData.message);
      return
    }
    
    toast(responseData.message, responseData.type);
    
    if(responseData.type === "success"){
      onSuccess();
    }
  
    // const responseData = await response.text();
    // console.log(responseData);
  } catch (error) {
    toast(error, 'error');
  }
}