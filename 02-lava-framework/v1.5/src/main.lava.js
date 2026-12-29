import { mount, render } from 'LavaVirtualDom'
import { Text } from 'lavaui'

function mainStage(){
    return Text('test')
}
mount(render(mainStage()))