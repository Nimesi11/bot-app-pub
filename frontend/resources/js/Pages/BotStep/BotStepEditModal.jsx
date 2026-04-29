import Modal from "react-bootstrap/Modal";
import {Button, FormGroup} from "react-bootstrap";

export function BotStepEditModal({ showModal, closeModal, saveEditedStep, setStepName, setStepDescription, name, description}) {
    return <>
        <Modal show={showModal} onHide={closeModal} >
            <Modal.Header closeButton>
                <Modal.Title>Редактирование шага</Modal.Title>
            </Modal.Header>
            <Modal.Body>
                <FormGroup>
                    <label form="inputName">Название</label>
                    <input type="text" className="form-control" value={name} onChange={e => {setStepName(e.target.value)}}/>
                </FormGroup>
                <FormGroup>
                    <label form="inputDescription">Описание</label>
                    <input type="text" className="form-control" value={description} onChange={e => setStepDescription(e.target.value)}/>
                </FormGroup>
            </Modal.Body>
            <Modal.Footer>
                <Button variant="secondary" onClick={closeModal}>
                    Закрыть
                </Button>
                <Button variant="primary" onClick={() => saveEditedStep()}>
                    Сохранить
                </Button>
            </Modal.Footer>
        </Modal>
    </>;
}