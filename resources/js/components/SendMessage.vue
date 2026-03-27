<template>
    <div>

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
  Live Chat
</button> 

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Chat with {{receivername}} {{receiverid}}</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form @submit.prevent ="sendMsg()">
        <div class="modal-body">
            <div class="col-md-12 form-group">
                <textarea rows="3" v-model="form.msg" class="form-control" id="input1" placeholder="Type Your Message"></textarea>
                <span class="text-success" v-if="succMessage.message">
                {{ succMessage.message }}
                </span>

                <span class="text-danger" v-if="errorMessage.message">
                {{ errorMessage.message }}
                </span>

                <span class="text-danger" v-if="errors.msg">
                {{ errors.msg[0] }}
                </span>
            </div> 
        </div>
        <div class="modal-footer">
            <button type="submit" class="btn btn-primary">Send Message</button>
        </div>
       </form>
    </div>
  </div>
</div>


    </div>
</template>

<script>

export default {
  props: ['receiverid', 'receivername'],

  data(){
    return{
        form:{
            'msg': "",
            'receiver_id': this.receiverid,
        },
        errors : {},
        errorMessage : {},
        succMessage : {},
    }
  },

  methods:{
    sendMsg(){
        console.log('clicked');
        axios.post('/send-message', this.form)
        .then((res)=>{
            this.form.msg = "",
            this.succMessage = res.data;
            this.errorMessage = '';
            console.log(res.data);
        })
        .catch((err)=>{
            if (err.response.status === 403) {
                this.errorMessage = err.response.data;
            }
             if (err.response.status === 422) {
            this.errors = err.response.data.errors;
            }
        })
    }
  }
};
</script>