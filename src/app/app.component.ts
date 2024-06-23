import { Component, OnInit } from '@angular/core';
import { FormBuilder, FormGroup } from '@angular/forms';
import { HttpClient } from '@angular/common/http';
import { Router} from '@angular/router';

@Component({
  selector: 'app-root',
  templateUrl: './app.component.html',
  styleUrls: ['./app.component.css']
})
export class AppComponent implements OnInit {

  form ! : FormGroup;

  btnAd : boolean = false;
  btnProf : boolean = false;
  btnEtu : boolean = false;
  constructor(
    private router : Router,
    private http: HttpClient,
    private formBuilder : FormBuilder){
     }

    showAdform() {
      this.btnAd = !this.btnAd;
    }
    showProfform() {
      this.btnProf= !this.btnProf;
    }
    showEtuform() {
      this.btnEtu = !this.btnEtu;
    }

  ngOnInit(){
    this.form = this.formBuilder.group({
    matricule : '',
    password : '',
  });

 }
 submitAdmin() {

  return console.log(this.form.getRawValue()) //this.http.post('http://localhost:8000/api/login', , {withCredentials : true}).subscribe(res => console.log(res));
}
}
