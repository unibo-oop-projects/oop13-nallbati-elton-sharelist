package sharelist.view.login;

import sharelist.controller.ViewObserver;

public interface LoginViewInterface {
	void loginResponse();
	void clearData();
	void commandFailed(String message);
	void commandRegisterOk(String message);
	void attachViewObserver(ViewObserver listener);
}