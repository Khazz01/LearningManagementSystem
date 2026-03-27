<template>
  <div class="row"  style=" width: 100%; ">
    <div class="col-sm-3 myUser">
        <ul class="user">
           <strong>Chat List</strong>
           <hr>
          <li v-for="(user, index) in users" :key="index">
            <a href="" @click.prevent="userMessage(user.id)">
              <img v-if="user.role === 'staff' " :src="user.photo ? '/upload/instructor_images/' + user.photo : '/upload/no_image.jpg' " alt="UserImage" class="userImg" /> 
               <img v-else-if="user.role === 'admin' " :src="user.photo ? '/upload/admin_images/' + user.photo : '/upload/no_image.jpg' " alt="UserImage" class="userImg" /> 
               <img v-else-if="user.role === 'student' " :src="user.photo ? '/upload/student_images/' + user.photo : '/upload/no_image.jpg' " alt="UserImage" class="userImg" /> &nbsp;
              <span class="username text-center">{{ user.name }}</span>
            </a>
          </li>
        </ul>
    </div>
    <div class="col-sm-9" v-if="selectedUser">
      <div class="card">
        <div class="card-header text-center myrow">
          <strong>Selected {{selectedUser.name}} </strong>
        </div>
        <div class="card-body chat-msg">
          

        <ul class="chat">

          <li 
            v-for="(message, index) in messages" 
            :key="index"
            :class="message.sender_id === loggedinUser.id ? 'buyer clearfix' : 'sender clearfix'"
            >

            <!-- RIGHT (ME) -->
            <template v-if="message.sender_id === loggedinUser.id">
              <span class="chat-img right clearfix mx-2">

                <img v-if="loggedinUser.role === 'staff'" 
                  :src="loggedinUser.photo ? '/upload/instructor_images/' + loggedinUser.photo : '/upload/no_image.jpg'"
                  class="userImg"
                />

                <img v-else-if="loggedinUser.role === 'student'" 
                  :src="loggedinUser.photo ? '/upload/student_images/' + loggedinUser.photo : '/upload/no_image.jpg'"
                  class="userImg"
                />

                <img v-else-if="loggedinUser.role === 'admin'" 
                  :src="loggedinUser.photo ? '/upload/admin_images/' + loggedinUser.photo : '/upload/no_image.jpg'"
                  class="userImg"
                />

              </span>

              <div class="chat-body clearfix">
                <div class="header clearfix">
                  <small class="left text-muted">
                    {{ timeAgo(message.created_at) }}
                  </small> &nbsp;
                  <strong class="right primary-font">
                    me
                  </strong>
                </div>
                <p style="color:white;">{{ message.message }}</p>
              </div>
            </template>

            <!-- LEFT (RECEIVER) -->
            <template v-else>
              <span class="chat-img left clearfix mx-2">

                <img v-if="selectedUser.role === 'staff'" 
                  :src="selectedUser.photo ? '/upload/instructor_images/' + selectedUser.photo : '/upload/no_image.jpg'"
                  class="userImg"
                />

                <img v-else-if="selectedUser.role === 'student'" 
                  :src="selectedUser.photo ? '/upload/student_images/' + selectedUser.photo : '/upload/no_image.jpg'"
                  class="userImg"
                />

                <img v-else-if="selectedUser.role === 'admin'" 
                  :src="selectedUser.photo ? '/upload/admin_images/' + selectedUser.photo : '/upload/no_image.jpg'"
                  class="userImg"
                />

              </span>

              <div class="chat-body2 clearfix">
                <div class="header clearfix">
                  <strong class="primary-font">
                    {{ selectedUser.name }}
                  </strong> &nbsp;
                  <small class="right text-muted">
                    {{ timeAgo(message.created_at) }}
                  </small>
                </div>
                <p style="color:white;">{{ message.message }}</p>
              </div>
            </template>

          </li>

        </ul>

  
        </div>
        <div class="card-footer">
          <div class="input-group">
            <input
              id="btn-input"
              type="text"
              v-model="msg"
              class="form-control input-sm"
              placeholder="Type your message here..."
            />
            <span class="input-group-btn">
              <button @click.prevent="sendMsg()" class="btn btn-primary">Send</button>
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import dayjs from 'dayjs'
import relativeTime from 'dayjs/plugin/relativeTime'

dayjs.extend(relativeTime)

export default {

  data(){
    return{
      users: {},
      messages: {},
      selectedUser: null,
      loggedinUser: null,
      msg: '',
    }
  },
  
  created(){
    this.getAllUser();
    setInterval(() => {
      if (this.selectedUser) {
        this.userMessage(this.selectedUser.id);
      }
    },3000);
  },
  
  methods:{
       timeAgo(date) {
          return dayjs(date).fromNow();
        },
      getAllUser(){
        axios.get('/get-users')
        .then((res)=>{
        this.users = res.data
        }).catch((err) =>{
          
        });
      },

      userMessage(id){
        axios.get('/user-messages/'+id)
        .then(res => {
          this.messages = res.data.messages,
          this.selectedUser = res.data.selectedUser;
          this.loggedinUser = res.data.loggedinUser;
        })
        .catch(err => {
          console.log(err.response?.data?.message || err);
        });
      },

      sendMsg(){
        console.log('clicked');
        axios.post('/reply-message', {receiver_id:this.selectedUser.id, msg:this.msg})
        .then((res)=>{
            this.msg = "",
            this.userMessage(this.selectedUser.id);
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
      },
  }

  // props: {
  //   userPhoto: String,
  //   fullUserPhoto: String,
  //   username: String,
  //   receiverProfile: Array,
  //   message: Array,
  // }
}
</script>
<style> 

.username {
  color: #000;
}

.myrow{
    background: #F3F3F3;
    padding: 25px;
}

.myUser{
     padding-top: 30px;
     overflow-y: scroll;
    height: 450px;
    background: #F2F6FA;
}
.user li {
  list-style: none;
  margin-top: 20px;
 
}

.user li a:hover {
  text-decoration: none;
  color: red;
}
.userImg {
  height: 35px;
  border-radius: 50%;
}
.chat {
  list-style: none;
  margin: 0;
  padding: 0;
}

.chat li {
  margin-bottom: 70px;
  padding-bottom: 5px;
  margin-top: 20px;
  width: 80%;
  height: 10px;
}

.chat li .chat-body p {
  margin: 0;
}

.chat-msg {
  overflow-y: scroll;
  height: 350px;
  background: #F2F6FA;
}
.chat-msg .chat-img {
  width: 100px;
  height: 100px;
}
.chat-msg .img-circle {
  border-radius: 50%;
}
.chat-msg .chat-img {
  display: inline-block;
}
.chat-msg .chat-body {
  display: inline-block;
  max-width: 45%;
  margin-right: -73px; 
  background-color: #043575;
  border-radius: 12.5px;
  padding: 15px;
}
.chat-msg .chat-body2 {
  display: inline-block;
  max-width: 80%;
  margin-left: -64px;
  background-color: #080000;
  border-radius: 12.5px;
  padding: 15px;
}
.chat-msg .chat-body strong {
  color: #0169da;
}

.chat-msg .buyer {
  text-align: right;
  float: right;
}
.chat-msg .buyer p {
  text-align: left;
}
.chat-msg .sender {
  text-align: left;
  float: left;
}
.chat-msg .left {
  float: left;
}
.chat-msg .right {
  float: right;
}

.clearfix {
  clear: both;
}
</style>

