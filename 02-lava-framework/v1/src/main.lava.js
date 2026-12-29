import '../core/Library/LavaUi';


let txt = ref('');

function mainStage() {

   return LavaApplication({
      Body: Input({
         model: txt
      })
   });
   
}

