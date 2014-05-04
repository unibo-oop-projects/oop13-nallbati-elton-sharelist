package sharelist.controller;

import sharelist.view.application.ApplicationView;
import sharelist.view.application.ApplicationViewInterface;
import sharelist.view.login.LoginViewInterface;
import sharelist.model.*;

/**
 * Intercetta gli eventi della View, commanda le modifiche al Modello, cambia la View
 * 
 * @author Elton Nallbati
 * @version 1.0
 */
public class Controller implements ViewObserver{
	
	private LoginViewInterface view;
	private ApplicationViewInterface applicationView;
	private ModelInterface model;
	private String username;
	private String password;
	
	/**
	 * Costruttore del Controllore
	 */
	public Controller(){
	}

	/**
	 * Setta la View al Controllore
	 * 
	 * @param view
	 * 				View
	 */
	public void setView(LoginViewInterface view) {
		this.view = view;
		this.view.attachViewObserver(this);
	}

	/**
	 * Setta il Modello al Controllore
	 * 
	 * @param model
	 * 				Modello
	 */
	public void setModel(ModelInterface model) {
		this.model = model;
	}
	
	
	@Override
	public void accessApplication(){
		this.applicationView = new ApplicationView("Utente: "+this.username);
		this.applicationView.attachViewObserver(this);
		this.commandLoadList(this.username, this.password);
		this.commandLoadNotification();
	}
	
	/**
	 * Invia le credenziali al server per effettuare il login utente.
	 * 
	 * @param username
	 * 				username utente
	 * @param password
	 * 				password utente
	 * @return un array di tipo Object composto da
	 * 				[Integer]	esito
	 * 				[String]	descrizione
	 */
	@Override
	public void commandLogin(String username, String password){
		this.username = username;
		this.password = password;
		try{
			Object[] access = this.model.login(username, password);
			Integer success = (Integer)access[0];
			if(success==1){
				this.view.loginResponse();
				accessApplication();
			} else {
				this.view.commandFailed(new String((String)access[1]));
			}
			
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandRegister(Object[] o){
		try{
			Object[] register =  this.model.register((String)o[0], (String)o[1], (String)o[2], (String)o[3]);
			this.view.commandRegisterOk(new String((String)register[1]));
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandLoadList(){
		this.commandLoadList(this.username, this.password);
	}
	
	@Override
	public void commandLoadList(String username, String password){
		try{
			Object[][] list = this.model.loadList(username, password);
			Integer success = (Integer)list[0][0];
			if(success > 0){
				this.commandLoadNotification();
				this.applicationView.loadList(list);
			} else {
				this.applicationView.commandFailed(new String((String)list[0][1]));
			}
			
		} catch (Exception e){
			this.applicationView.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandAddList(Object[] o){
		try{
			Object[] addList =  this.model.addList(this.username, this.password, (String)o[0]);
			Integer success = (Integer)addList[0];
			if(success > 0){
				this.commandLoadList(this.username, this.password);
			} else {
				this.view.commandFailed(new String((String)addList[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandEditList(Object[] o){
		try{
			Object[] addList =  this.model.editList(this.username, this.password, (String)o[0], (String)o[1]);
			Integer success = (Integer)addList[0];
			if(success > 0){
				this.commandLoadList(this.username, this.password);
			} else {
				this.view.commandFailed(new String((String)addList[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandDeleteList(Object[] o){
		try{
			Object[] deleteList =  this.model.deleteList(this.username, this.password, (String)o[0]);
			Integer success = (Integer)deleteList[0];
			if(success > 0){
				this.commandLoadList(this.username, this.password);
			} else {
				this.view.commandFailed(new String((String)deleteList[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandLoadAttivita(String username, String password, String idList){
		try{
			Object[][] attivita = this.model.loadAttivita(username, password, idList);
			Integer success = (Integer)attivita[0][0];
			if(success > 0){
				this.applicationView.loadAttivita(attivita);
			} else {
				this.applicationView.commandFailed(new String((String)attivita[0][1]));
			}
			
		} catch (Exception e){
			this.applicationView.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandLoadAttivitaFromView(String idList){
		this.commandLoadAttivita(this.username, this.password, idList);
	}
	
	@Override
	public void commandAddAttivita(Object[] o){
		try{
			Object[] addAttivita =  this.model.addAttivita(this.username, this.password, (String)o[0], (String)o[1]);
			Integer success = (Integer)addAttivita[0];
			if(success > 0){
				this.commandLoadAttivita(this.username, this.password, (String)o[0]);
			} else {
				this.view.commandFailed(new String((String)addAttivita[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandEditAttivita(Object[] o){
		try{
			Object[] addList =  this.model.editAttivita(this.username, this.password, (String)o[0], (String)o[1], (String)o[2], (String)o[3], (String)o[4]);
			Integer success = (Integer)addList[0];
			if(success > 0){
				this.commandLoadAttivita(this.username, this.password, (String)o[0]);
			} else {
				this.view.commandFailed(new String((String)addList[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandDeleteAttivita(Object[] o){
		try{
			Object[] deleteAttivita =  this.model.deleteAttivita(this.username, this.password, (String)o[0], (String)o[1]);
			Integer success = (Integer)deleteAttivita[0];
			if(success > 0){
				this.commandLoadAttivita(this.username, this.password, (String)o[0]);
			} else {
				this.view.commandFailed(new String((String)deleteAttivita[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandLoadMember(String idList){
		try{
			Object[][] member = this.model.loadMember(this.username, this.password, idList);
			Integer success = (Integer)member[0][0];
			if(success > 0){
				this.applicationView.loadMember(member);
			} else {
				this.applicationView.commandFailed(new String((String)member[0][1]));
			}	
		} catch (Exception e){
			this.applicationView.commandFailed(e.getMessage());
		}
	}
	@Override
	public void commandAggiungiMember(String username_new_person, String id_list, String list){
		try{
			Object[] addMember =  this.model.addMember(this.username, this.password, username_new_person, id_list, list);
			Integer success = (Integer)addMember[0];
			if(success > 0){
				this.commandLoadMember(id_list);
			} else {
				this.view.commandFailed(new String((String)addMember[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	@Override
	public void commandDeleteMember(String id, String id_list){
		try{
			Object[] deleteMember =  this.model.deleteMember(this.username, this.password, id, id_list);
			Integer success = (Integer)deleteMember[0];
			if(success > 0){
				this.commandLoadMember(id_list);
			} else {
				this.view.commandFailed(new String((String)deleteMember[1]));
			}
		} catch (Exception e){
			this.view.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandLoadNotification(){
		try{
			Object[][] notification = this.model.loadNotification(this.username, this.password);
			Integer success = (Integer)notification[0][0];
			if(success > 0){
				this.applicationView.loadNotification(notification);
			} else {
				this.applicationView.commandFailed(new String((String)notification[0][1]));
			}
			
		} catch (Exception e){
			//this.applicationView.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandAccettaListaNotification(String id, String id_list){
		try{
			Object[] notification = this.model.acceptListNotification(this.username, this.password, id, id_list);
			Integer success = (Integer)notification[0];
			if(success > 0){
				this.commandLoadNotification();
				this.commandLoadList();
			} else {
				this.applicationView.commandFailed(new String((String)notification[1]));
			}
			
		} catch (Exception e){
			this.applicationView.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandReadNotification(){
		try{
			Object[] notification = this.model.readNotification(this.username, this.password);
			Integer success = (Integer)notification[0];
			if(success > 0){
				this.commandLoadNotification();
			} else {
				this.applicationView.commandFailed(new String((String)notification[1]));
			}
			
		} catch (Exception e){
			this.applicationView.commandFailed(e.getMessage());
		}
	}
	
	@Override
	public void commandQuit(){
		System.exit(0);
	}
	
}
